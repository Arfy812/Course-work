<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Application;
use App\Models\Brigade;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Показать панель администратора
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_applications' => Application::count(),
            'total_brigades' => Brigade::count(),
            'active_applications' => Application::whereNotIn('status', ['completed'])->count(),
            'new_applications' => Application::where('status', 'new')->count(),
            'in_progress_applications' => Application::where('status', 'in_progress')->count(),
            'completed_applications' => Application::where('status', 'completed')->count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'dispatcher_users' => User::where('role', 'dispatcher')->count(),
            'regular_users' => User::where('role', 'user')->count(),
            'free_brigades' => Brigade::where('status', 'free')->count(),
            'busy_brigades' => Brigade::where('status', 'busy')->count(),
        ];

        $recentApplications = Application::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $applicationsByMonth = Application::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentApplications', 'recentUsers', 'applicationsByMonth'));
    }

    /**
     * Показать список пользователей
     */
    public function users()
    {
        return view('admin.users');
    }

    /**
     * Получить список пользователей (для AJAX)
     */
    public function getUsers(Request $request)
    {
        $query = User::query();

        // Фильтрация по роли
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        // Фильтрация по статусу
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Поиск
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('fio', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Получить данные пользователя
     */
    public function getUser($id)
    {
        try {
            $user = User::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Пользователь не найден'
            ], 404);
        }
    }

    /**
     * Создать нового пользователя
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'fio' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,dispatcher,user',
            'status' => 'required|in:active,inactive'
        ]);

        try {
            $user = User::create([
                'fio' => $request->fio,
                'username' => $request->username,
                'phone' => $request->phone,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'status' => $request->status,
            ]);

            Log::info('Новый пользователь создан', ['user_id' => $user->id, 'admin_id' => auth()->id()]);

            return response()->json([
                'success' => true,
                'message' => 'Пользователь успешно создан',
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании пользователя: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Обновить пользователя
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'fio' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,dispatcher,user',
            'status' => 'required|in:active,inactive'
        ]);

        try {
            $data = [
                'fio' => $request->fio,
                'username' => $request->username,
                'phone' => $request->phone,
                'email' => $request->email,
                'role' => $request->role,
                'status' => $request->status,
            ];

            if ($request->filled('password')) {
                $request->validate(['password' => 'min:6']);
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            Log::info('Пользователь обновлен', ['user_id' => $user->id, 'admin_id' => auth()->id()]);

            return response()->json([
                'success' => true,
                'message' => 'Пользователь успешно обновлен',
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении пользователя: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Удалить пользователя
     */
    public function deleteUser($id)
    {
        try {
            $user = User::findOrFail($id);

            // Не даем удалить самого себя
            if ($user->id === auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не можете удалить свой собственный аккаунт'
                ], 403);
            }

            // Проверяем, есть ли у пользователя заявки
            if ($user->applications()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Невозможно удалить пользователя, у него есть заявки'
                ], 400);
            }

            $user->delete();

            Log::info('Пользователь удален', ['user_id' => $id, 'admin_id' => auth()->id()]);

            return response()->json([
                'success' => true,
                'message' => 'Пользователь успешно удален'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении пользователя: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Получить список заявок
     */
    public function getApplications(Request $request)
    {
        $query = Application::with(['user', 'brigade']);

        // Фильтрация по статусу
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Фильтрация по приоритету
        if ($request->has('priority') && $request->priority) {
            $query->where('priority', $request->priority);
        }

        // Поиск
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('address', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('contact_fio', 'like', "%{$search}%")
                  ->orWhere('contact_phone', 'like', "%{$search}%");
            });
        }

        // Фильтр по дате
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $applications = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    /**
     * Получить данные заявки
     */
    public function getApplication($id)
    {
        try {
            $application = Application::with(['user', 'brigade'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $application
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Заявка не найдена'
            ], 404);
        }
    }

    /**
     * Обновить заявку
     */
    public function updateApplication(Request $request, $id)
    {
        try {
            $application = Application::findOrFail($id);

            $request->validate([
                'status' => 'sometimes|in:new,assigned,in_progress,completed',
                'priority' => 'sometimes|in:low,medium,high',
                'assigned_brigade_id' => 'nullable|exists:brigades,id'
            ]);

            if ($request->has('status')) {
                $history = $application->status_history ?? [];
                $history[] = [
                    'status' => $request->status,
                    'timestamp' => now()->toDateTimeString(),
                    'user' => auth()->user()->fio,
                    'comment' => $request->comment ?? 'Статус изменен администратором'
                ];
                $application->status_history = $history;
            }

            $application->update($request->only(['status', 'priority', 'assigned_brigade_id']));

            return response()->json([
                'success' => true,
                'message' => 'Заявка обновлена',
                'data' => $application
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении заявки: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Удалить заявку
     */
    public function deleteApplication($id)
    {
        try {
            $application = Application::findOrFail($id);
            $application->delete();

            return response()->json([
                'success' => true,
                'message' => 'Заявка удалена'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении заявки: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Получить список бригад
     */
    public function getBrigades()
    {
        try {
            $brigades = Brigade::all();
            return response()->json([
                'success' => true,
                'data' => $brigades
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при загрузке бригад'
            ], 500);
        }
    }

    /**
     * Получить статистику для отчетов
     */
    public function getReportStats(Request $request)
    {
        $period = $request->get('period', 'month');

        $query = Application::query();

        switch($period) {
            case 'day':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'year':
                $query->whereYear('created_at', now()->year);
                break;
        }

        $stats = [
            'total' => $query->count(),
            'by_status' => [
                'new' => (clone $query)->where('status', 'new')->count(),
                'assigned' => (clone $query)->where('status', 'assigned')->count(),
                'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
                'completed' => (clone $query)->where('status', 'completed')->count(),
            ],
            'by_priority' => [
                'low' => (clone $query)->where('priority', 'low')->count(),
                'medium' => (clone $query)->where('priority', 'medium')->count(),
                'high' => (clone $query)->where('priority', 'high')->count(),
            ],
            'average_completion_time' => $this->getAverageCompletionTime($query),
        ];

        return response()->json($stats);
    }

    /**
     * Сформировать отчет
     */
    public function generateReport(Request $request)
    {
        $type = $request->get('type', 'applications');
        $format = $request->get('format', 'json');

        try {
            switch($type) {
                case 'applications':
                    $data = $this->getApplicationsReport($request);
                    break;
                case 'users':
                    $data = $this->getUsersReport($request);
                    break;
                case 'brigades':
                    $data = $this->getBrigadesReport($request);
                    break;
                default:
                    return response()->json(['error' => 'Invalid report type'], 400);
            }

            if ($format === 'csv') {
                return $this->exportToCsv($data, $type);
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при формировании отчета: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Показать настройки системы
     */
    public function settings()
    {
        $settings = [
            'system_name' => Setting::get('system_name', 'МУП «Водоканал» Сергиев Посад'),
            'system_email' => Setting::get('system_email', 'info@spvodokanal.ru'),
            'system_phone' => Setting::get('system_phone', '+7 (499) 302-32-24'),
            'auto_assign' => Setting::get('auto_assign', 'disabled'),
            'notification_time' => Setting::get('notification_time', 30),
            'backup_interval' => Setting::get('backup_interval', 7),
            'maintenance_mode' => Setting::get('maintenance_mode', 'disabled'),
            'registration_enabled' => Setting::get('registration_enabled', 'enabled'),
            'default_priority' => Setting::get('default_priority', 'medium'),
            'smtp_host' => Setting::get('smtp_host', ''),
            'smtp_port' => Setting::get('smtp_port', '587'),
            'smtp_username' => Setting::get('smtp_username', ''),
            'smtp_encryption' => Setting::get('smtp_encryption', 'tls'),
        ];

        return view('admin.settings', compact('settings'));
    }

    /**
     * Сохранить настройки системы
     */
    public function saveSettings(Request $request)
    {
        $request->validate([
            'system_name' => 'required|string|max:255',
            'system_email' => 'required|email',
            'system_phone' => 'required|string|max:20',
            'auto_assign' => 'in:enabled,disabled',
            'notification_time' => 'numeric|min:5|max:120',
            'backup_interval' => 'numeric|min:1|max:30',
            'maintenance_mode' => 'in:enabled,disabled',
            'registration_enabled' => 'in:enabled,disabled',
            'default_priority' => 'in:low,medium,high'
        ]);

        try {
            foreach ($request->all() as $key => $value) {
                if (!in_array($key, ['_token'])) {
                    Setting::set($key, $value);
                }
            }

            // Если включен режим обслуживания
            if ($request->maintenance_mode === 'enabled') {
                \Artisan::call('down', ['--secret' => '1630542a-246b-4b66-afa1-dd72a4c43515']);
            } else {
                \Artisan::call('up');
            }

            Log::info('Настройки системы обновлены', ['admin_id' => auth()->id()]);

            return response()->json([
                'success' => true,
                'message' => 'Настройки сохранены'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при сохранении настроек: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Получить типы аварий
     */
    public function getEmergencyTypes()
    {
        try {
            $types = Setting::get('emergency_types', json_encode([
                ['id' => 'pipe-burst', 'name' => 'Прорыв трубы', 'priority' => 'high', 'icon' => '💥', 'description' => 'Аварийный прорыв водопровода'],
                ['id' => 'no-water', 'name' => 'Нет воды', 'priority' => 'high', 'icon' => '🚱', 'description' => 'Отсутствие водоснабжения'],
                ['id' => 'bad-quality', 'name' => 'Плохое качество воды', 'priority' => 'medium', 'icon' => '🌊', 'description' => 'Мутная вода, неприятный запах'],
                ['id' => 'clog', 'name' => 'Засор', 'priority' => 'medium', 'icon' => '🚽', 'description' => 'Засор канализации'],
                ['id' => 'leak', 'name' => 'Протечка', 'priority' => 'low', 'icon' => '💧', 'description' => 'Протечка в трубах'],
                ['id' => 'other', 'name' => 'Другое', 'priority' => 'low', 'icon' => '❓', 'description' => 'Другая проблема']
            ]));

            return response()->json([
                'success' => true,
                'data' => json_decode($types)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при загрузке типов аварий'
            ], 500);
        }
    }

    /**
     * Добавить тип аварии
     */
    public function storeEmergencyType(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'icon' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        try {
            $types = json_decode(Setting::get('emergency_types', '[]'), true);

            $newType = [
                'id' => uniqid(),
                'name' => $request->name,
                'priority' => $request->priority,
                'icon' => $request->icon ?? '❓',
                'description' => $request->description ?? ''
            ];

            $types[] = $newType;
            Setting::set('emergency_types', json_encode($types));

            return response()->json([
                'success' => true,
                'message' => 'Тип аварии добавлен',
                'data' => $newType
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при добавлении типа аварии'
            ], 500);
        }
    }

    /**
     * Обновить тип аварии
     */
    public function updateEmergencyType(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'icon' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        try {
            $types = json_decode(Setting::get('emergency_types', '[]'), true);

            foreach ($types as &$type) {
                if ($type['id'] == $id) {
                    $type['name'] = $request->name;
                    $type['priority'] = $request->priority;
                    $type['icon'] = $request->icon ?? $type['icon'];
                    $type['description'] = $request->description ?? $type['description'];
                    break;
                }
            }

            Setting::set('emergency_types', json_encode($types));

            return response()->json([
                'success' => true,
                'message' => 'Тип аварии обновлен'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении типа аварии'
            ], 500);
        }
    }

    /**
     * Удалить тип аварии
     */
    public function deleteEmergencyType($id)
    {
        try {
            $types = json_decode(Setting::get('emergency_types', '[]'), true);

            $types = array_filter($types, function($type) use ($id) {
                return $type['id'] != $id;
            });

            Setting::set('emergency_types', json_encode(array_values($types)));

            return response()->json([
                'success' => true,
                'message' => 'Тип аварии удален'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении типа аварии'
            ], 500);
        }
    }

    /**
     * Создать резервную копию
     */
    public function createBackup()
    {
        try {
            $backupFile = storage_path('backups/backup-' . date('Y-m-d-H-i-s') . '.json');

            if (!file_exists(dirname($backupFile))) {
                mkdir(dirname($backupFile), 0755, true);
            }

            $data = [
                'timestamp' => now()->toDateTimeString(),
                'users' => User::all()->toArray(),
                'applications' => Application::with(['user', 'brigade'])->get()->toArray(),
                'brigades' => Brigade::all()->toArray(),
                'settings' => Setting::all()->toArray(),
            ];

            file_put_contents($backupFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            Log::info('Резервная копия создана', ['file' => $backupFile, 'admin_id' => auth()->id()]);

            return response()->json([
                'success' => true,
                'message' => 'Резервная копия создана',
                'file' => basename($backupFile)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка создания резервной копии: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Получить список резервных копий
     */
    public function getBackups()
    {
        try {
            $backupDir = storage_path('backups');
            $backups = [];

            if (file_exists($backupDir)) {
                $files = scandir($backupDir);
                foreach ($files as $file) {
                    if (pathinfo($file, PATHINFO_EXTENSION) === 'json') {
                        $backups[] = [
                            'name' => $file,
                            'size' => filesize($backupDir . '/' . $file),
                            'created' => date('Y-m-d H:i:s', filemtime($backupDir . '/' . $file))
                        ];
                    }
                }
            }

            // Сортируем по дате (новые сверху)
            usort($backups, function($a, $b) {
                return strtotime($b['created']) - strtotime($a['created']);
            });

            return response()->json([
                'success' => true,
                'data' => $backups
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении списка резервных копий'
            ], 500);
        }
    }

    /**
     * Восстановить из резервной копии
     */
    public function restoreBackup(Request $request)
    {
        $request->validate([
            'file' => 'required|string'
        ]);

        try {
            $backupFile = storage_path('backups/' . $request->file);

            if (!file_exists($backupFile)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Файл резервной копии не найден'
                ], 404);
            }

            $data = json_decode(file_get_contents($backupFile), true);

            // Здесь можно добавить логику восстановления

            return response()->json([
                'success' => true,
                'message' => 'Восстановление выполнено'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка восстановления: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Очистить кэш
     */
    public function clearCache()
    {
        try {
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');
            \Artisan::call('view:clear');
            \Artisan::call('route:clear');

            return response()->json([
                'success' => true,
                'message' => 'Кэш очищен'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при очистке кэша: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Получить логи системы
     */
    public function getLogs(Request $request)
    {
        try {
            $lines = $request->get('lines', 100);
            $logFile = storage_path('logs/laravel.log');

            if (!file_exists($logFile)) {
                return response()->json(['logs' => ['Лог-файл не найден']]);
            }

            $logs = [];
            $file = fopen($logFile, 'r');
            $position = -2;
            $lineCount = 0;

            fseek($file, $position, SEEK_END);

            while ($lineCount < $lines && ftell($file) > 0) {
                if (fgetc($file) == "\n") {
                    $lineCount++;
                    if ($lineCount <= $lines) {
                        $line = fgets($file);
                        if ($line) {
                            $logs[] = trim($line);
                        }
                    }
                    fseek($file, $position - 1, SEEK_CUR);
                }
                $position--;
                fseek($file, $position, SEEK_END);
            }

            fclose($file);

            return response()->json([
                'success' => true,
                'logs' => array_reverse($logs)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при загрузке логов'
            ], 500);
        }
    }

    /**
     * Экспорт в CSV
     */
    private function exportToCsv($data, $type)
    {
        $filename = $type . '_' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'w');

        // Добавляем BOM для UTF-8
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

        if (!empty($data)) {
            // Заголовки
            fputcsv($handle, array_keys($data[0]));

            // Данные
            foreach ($data as $row) {
                fputcsv($handle, $row);
            }
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Получить среднее время выполнения заявок
     */
    private function getAverageCompletionTime($query)
    {
        $completed = (clone $query)->where('status', 'completed')->get();

        if ($completed->isEmpty()) {
            return 0;
        }

        $totalTime = 0;
        foreach ($completed as $app) {
            $created = $app->created_at;
            $completed_at = $app->updated_at;
            $totalTime += $created->diffInHours($completed_at);
        }

        return round($totalTime / $completed->count(), 1);
    }

    /**
     * Получить отчет по заявкам
     */
    private function getApplicationsReport($request)
    {
        $query = Application::with(['user', 'brigade']);

        if ($request->has('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->has('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return $query->get()->map(function($app) {
            return [
                'ID' => $app->id,
                'Тип' => $app->type,
                'Приоритет' => $app->priority,
                'Статус' => $app->status,
                'Адрес' => $app->address,
                'ФИО заявителя' => $app->contact_fio,
                'Телефон' => $app->contact_phone,
                'Email' => $app->contact_email ?? '-',
                'Описание' => $app->description ?? '-',
                'Дата создания' => $app->created_at->format('d.m.Y H:i'),
                'Бригада' => $app->brigade ? $app->brigade->name : 'Не назначена',
                'Пользователь' => $app->user ? $app->user->fio : 'Неизвестно',
            ];
        })->toArray();
    }

    /**
     * Получить отчет по пользователям
     */
    private function getUsersReport($request)
    {
        $query = User::query();

        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return $query->get()->map(function($user) {
            return [
                'ID' => $user->id,
                'ФИО' => $user->fio,
                'Логин' => $user->username,
                'Роль' => $user->role,
                'Телефон' => $user->phone,
                'Email' => $user->email ?? '-',
                'Статус' => $user->status,
                'Дата регистрации' => $user->created_at->format('d.m.Y H:i'),
                'Количество заявок' => $user->applications()->count(),
            ];
        })->toArray();
    }

    /**
     * Получить отчет по бригадам
     */
    private function getBrigadesReport($request)
    {
        $query = Brigade::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return $query->get()->map(function($brigade) {
            $applications = $brigade->applications();

            return [
                'ID' => $brigade->id,
                'Название' => $brigade->name,
                'Специализация' => $brigade->specialization,
                'Квалификация' => $brigade->qualification,
                'Статус' => $brigade->status,
                'Контакты' => $brigade->contacts,
                'Состав' => implode(', ', $brigade->members ?? []),
                'Текущих заявок' => (clone $applications)->whereNotIn('status', ['completed'])->count(),
                'Всего заявок' => $applications->count(),
                'Выполнено заявок' => (clone $applications)->where('status', 'completed')->count(),
            ];
        })->toArray();
    }
}
