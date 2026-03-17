<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Brigade;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DispatcherController extends Controller
{
    /**
     * Показать панель диспетчера
     */
    public function dashboard()
    {
        $stats = [
            'new' => Application::where('status', 'new')->count(),
            'in_progress' => Application::where('status', 'in_progress')->count(),
            'assigned' => Application::where('status', 'assigned')->count(),
            'completed' => Application::where('status', 'completed')->count(),
            'critical' => Application::where('priority', 'high')->whereNotIn('status', ['completed'])->count(),
            'free_brigades' => Brigade::where('status', 'free')->count(),
            'busy_brigades' => Brigade::where('status', 'busy')->count(),
        ];

        $recentApplications = Application::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $criticalApplications = Application::where('priority', 'high')
            ->whereNotIn('status', ['completed'])
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $brigades = Brigade::all();

        return view('dispatcher.dashboard', compact('stats', 'recentApplications', 'criticalApplications', 'brigades'));
    }

    /**
     * Страница управления бригадами
     */
    public function brigades()
    {
        return view('dispatcher.brigades');
    }

    /**
     * Страница чата
     */
    public function chat()
    {
        return view('dispatcher.chat');
    }

    /**
     * Страница отчетов
     */
    public function reports()
    {
        return view('dispatcher.reports');
    }

    /**
     * Получить список заявок для диспетчера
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

        $applications = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    /**
     * Получить критические заявки
     */
    public function getCriticalApplications()
    {
        $applications = Application::where('priority', 'high')
            ->whereNotIn('status', ['completed'])
            ->with(['user', 'brigade'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($applications);
    }

    /**
     * Получить данные заявки для просмотра
     */
    public function getApplication($id)
    {
        try {
            $application = Application::with(['user', 'brigade', 'messages' => function($query) {
                $query->with('user')->orderBy('created_at', 'desc')->limit(10);
            }])->findOrFail($id);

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
     * Показать страницу просмотра заявки
     */
    public function showApplication($id)
    {
        try {
            $application = Application::with(['user', 'brigade'])->findOrFail($id);
            $brigades = Brigade::where('status', 'free')->orWhere('id', $application->assigned_brigade_id)->get();

            return view('dispatcher.application-view', compact('application', 'brigades'));
        } catch (\Exception $e) {
            return redirect()->route('dispatcher.dashboard')->with('error', 'Заявка не найдена');
        }
    }

    /**
     * Получить статусы бригад
     */
    public function getBrigadeStatuses()
    {
        $brigades = Brigade::select('id', 'name', 'status', 'specialization', 'contacts', 'location', 'members')
            ->get();

        return response()->json($brigades);
    }

    /**
     * Получить список всех бригад для управления
     */
    public function getBrigades()
    {
        try {
            $brigades = Brigade::with('applications')->get();

            return response()->json([
                'success' => true,
                'data' => $brigades
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка загрузки бригад'
            ], 500);
        }
    }

    /**
     * Получить данные бригады
     */
    public function getBrigade($id)
    {
        try {
            $brigade = Brigade::with('applications')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $brigade
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Бригада не найдена'
            ], 404);
        }
    }

    /**
     * Создать новую бригаду
     */
    public function storeBrigade(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'members' => 'required|array|min:1',
            'contacts' => 'required|string|max:255',
            'qualification' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'status' => 'required|in:free,busy,on_way,on_site'
        ]);

        try {
            $brigade = Brigade::create([
                'name' => $request->name,
                'members' => $request->members,
                'contacts' => $request->contacts,
                'qualification' => $request->qualification,
                'specialization' => $request->specialization,
                'status' => $request->status,
                'location' => $request->location ?? '',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Бригада успешно создана',
                'data' => $brigade
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка создания бригады: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Обновить бригаду
     */
    public function updateBrigade(Request $request, $id)
    {
        $brigade = Brigade::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'members' => 'required|array|min:1',
            'contacts' => 'required|string|max:255',
            'qualification' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'status' => 'required|in:free,busy,on_way,on_site'
        ]);

        try {
            $brigade->update([
                'name' => $request->name,
                'members' => $request->members,
                'contacts' => $request->contacts,
                'qualification' => $request->qualification,
                'specialization' => $request->specialization,
                'status' => $request->status,
                'location' => $request->location ?? $brigade->location,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Бригада успешно обновлена',
                'data' => $brigade
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка обновления бригады: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Удалить бригаду
     */
    public function deleteBrigade($id)
    {
        try {
            $brigade = Brigade::findOrFail($id);

            // Проверяем, есть ли у бригады активные заявки
            $activeApplications = Application::where('assigned_brigade_id', $id)
                ->whereNotIn('status', ['completed'])
                ->count();

            if ($activeApplications > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Нельзя удалить бригаду, у которой есть активные заявки'
                ], 400);
            }

            $brigade->delete();

            return response()->json([
                'success' => true,
                'message' => 'Бригада успешно удалена'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка удаления бригады: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Обновить местоположение бригады
     */
    public function updateBrigadeLocation(Request $request, $id)
    {
        $brigade = Brigade::findOrFail($id);

        $request->validate([
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        try {
            $brigade->update([
                'location' => $request->location,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Местоположение обновлено'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка обновления местоположения'
            ], 500);
        }
    }

    /**
     * Назначить бригаду на заявку
     */
    public function assignBrigade(Request $request, $id)
    {
        try {
            $application = Application::findOrFail($id);

            $request->validate([
                'brigade_id' => 'required|exists:brigades,id'
            ]);

            $brigade = Brigade::findOrFail($request->brigade_id);

            // Проверяем, свободна ли бригада
            if ($brigade->status !== 'free' && $brigade->id != $application->assigned_brigade_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Бригада не свободна'
                ], 400);
            }

            $application->assigned_brigade_id = $brigade->id;
            $application->status = 'assigned';
            $application->save();

            $brigade->status = 'busy';
            $brigade->save();

            // Добавляем запись в историю
            $history = $application->status_history ?? [];
            $history[] = [
                'status' => 'assigned',
                'timestamp' => now()->toDateTimeString(),
                'user' => Auth::user()->fio,
                'comment' => "Назначена бригада: {$brigade->name}"
            ];
            $application->status_history = $history;
            $application->save();

            return response()->json([
                'success' => true,
                'message' => 'Бригада успешно назначена'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка назначения бригады: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Отменить назначение бригады
     */
    public function unassignBrigade(Request $request, $id)
    {
        try {
            $application = Application::findOrFail($id);

            if (!$application->assigned_brigade_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Бригада не назначена'
                ], 400);
            }

            $brigade = Brigade::find($application->assigned_brigade_id);

            if ($brigade) {
                $brigade->status = 'free';
                $brigade->save();
            }

            $application->assigned_brigade_id = null;
            $application->status = 'new';
            $application->save();

            // Добавляем запись в историю
            $history = $application->status_history ?? [];
            $history[] = [
                'status' => 'new',
                'timestamp' => now()->toDateTimeString(),
                'user' => Auth::user()->fio,
                'comment' => 'Назначение бригады отменено'
            ];
            $application->status_history = $history;
            $application->save();

            return response()->json([
                'success' => true,
                'message' => 'Назначение бригады отменено'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка отмены назначения: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Завершить заявку (отметить как выполненную)
     */
    public function completeApplication(Request $request, $id)
    {
        try {
            $application = Application::findOrFail($id);

            $request->validate([
                'completion_comment' => 'nullable|string|max:500',
                'completion_time' => 'nullable|date',
                'work_description' => 'nullable|string|max:1000'
            ]);

            // Проверяем, можно ли завершить заявку
            if ($application->status === 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Заявка уже завершена'
                ], 400);
            }

            // Если была назначена бригада, освобождаем её
            if ($application->assigned_brigade_id) {
                $brigade = Brigade::find($application->assigned_brigade_id);
                if ($brigade) {
                    $brigade->status = 'free';
                    $brigade->save();
                }
            }

            // Добавляем запись в историю
            $history = $application->status_history ?? [];
            $history[] = [
                'status' => 'completed',
                'timestamp' => now()->toDateTimeString(),
                'user' => Auth::user()->fio,
                'comment' => $request->completion_comment ?? 'Заявка выполнена',
                'work_description' => $request->work_description,
                'completion_time' => $request->completion_time ?? now()->toDateTimeString()
            ];

            // Обновляем заявку
            $application->status = 'completed';
            $application->status_history = $history;
            $application->completed_at = now();
            $application->completion_comment = $request->completion_comment;
            $application->work_description = $request->work_description;
            $application->save();

            // Отправляем уведомление пользователю
            if ($application->user_id) {
                Message::create([
                    'application_id' => $application->id,
                    'user_id' => Auth::id(),
                    'message' => '✅ Заявка выполнена. Спасибо за обращение!' .
                        ($request->work_description ? "\n\nВыполненные работы:\n" . $request->work_description : ''),
                    'is_read' => false
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Заявка успешно завершена',
                'data' => $application
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при завершении заявки: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Обновить статус заявки
     */
    public function updateApplicationStatus(Request $request, $id)
    {
        try {
            $application = Application::findOrFail($id);

            $request->validate([
                'status' => 'required|in:new,assigned,in_progress,completed',
                'comment' => 'nullable|string'
            ]);

            $history = $application->status_history ?? [];
            $history[] = [
                'status' => $request->status,
                'timestamp' => now()->toDateTimeString(),
                'user' => Auth::user()->fio,
                'comment' => $request->comment ?? 'Статус изменен диспетчером'
            ];

            $application->status = $request->status;
            $application->status_history = $history;
            $application->save();

            return response()->json([
                'success' => true,
                'message' => 'Статус заявки обновлен'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка обновления статуса: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Получить активные чаты
     */
    public function getActiveChats()
    {
        $applications = Application::whereHas('messages')
            ->with(['user', 'messages' => function($query) {
                $query->latest()->limit(1);
            }])
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json($applications);
    }

    /**
     * Получить сообщения чата
     */
    public function getChatMessages($applicationId)
    {
        $messages = Message::where('application_id', $applicationId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        // Отмечаем сообщения как прочитанные
        Message::where('application_id', $applicationId)
            ->where('user_id', '!=', Auth::id())
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    /**
     * Отправить сообщение
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'message' => 'required|string'
        ]);

        try {
            $message = Message::create([
                'application_id' => $request->application_id,
                'user_id' => Auth::id(),
                'message' => $request->message,
                'is_read' => false
            ]);

            $message->load('user');

            // Обновляем время последнего обновления заявки
            Application::where('id', $request->application_id)->touch();

            return response()->json([
                'success' => true,
                'message' => 'Сообщение отправлено',
                'data' => $message
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка отправки сообщения'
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
            'by_day' => (clone $query)->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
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
        $from = $request->get('from');
        $to = $request->get('to');

        try {
            $query = Application::with(['user', 'brigade']);

            if ($from) {
                $query->whereDate('created_at', '>=', $from);
            }
            if ($to) {
                $query->whereDate('created_at', '<=', $to);
            }

            $applications = $query->get();

            $data = $applications->map(function($app) {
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

            if ($format === 'csv') {
                return $this->exportToCsv($data, 'applications');
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка формирования отчета: ' . $e->getMessage()
            ], 500);
        }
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
     * Экспорт в CSV
     */
    private function exportToCsv($data, $type)
    {
        $filename = $type . '_' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'w');

        // Добавляем BOM для UTF-8
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

        if (!empty($data)) {
            fputcsv($handle, array_keys($data[0]));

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
}
