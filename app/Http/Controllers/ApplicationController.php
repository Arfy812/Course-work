<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Brigade;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function create()
    {
        return view('applications.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required',
            'address' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'contact_fio' => 'required',
            'contact_phone' => 'required',
            'contact_email' => 'nullable|email',
            'description' => 'nullable',
            'photos' => 'nullable|array'
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'new';
        $data['status_history'] = [
            [
                'status' => 'new',
                'timestamp' => now()->toDateTimeString(),
                'user' => Auth::user()->fio
            ]
        ];

        if ($request->hasFile('photos')) {
            $photos = [];
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('applications', 'public');
                $photos[] = $path;
            }
            $data['photos'] = $photos;
        }

        $application = Application::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Заявка успешно создана',
            'application_id' => $application->id
        ]);
    }

    public function show($id)
    {
        $application = Application::with(['user', 'brigade', 'messages.user'])->findOrFail($id);

        if (Auth::user()->role === 'user' && $application->user_id !== Auth::id()) {
            abort(403);
        }

        return view('applications.show', compact('application'));
    }

    public function getUserApplications()
    {
        $applications = Application::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($applications);
    }

    public function updateStatus(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        if (!in_array(Auth::user()->role, ['admin', 'dispatcher'])) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:new,assigned,in_progress,completed'
        ]);

        $history = $application->status_history ?? [];
        $history[] = [
            'status' => $request->status,
            'timestamp' => now()->toDateTimeString(),
            'user' => Auth::user()->fio
        ];

        $application->status = $request->status;
        $application->status_history = $history;
        $application->save();

        return response()->json([
            'success' => true,
            'message' => 'Статус обновлен'
        ]);
    }

    public function assignBrigade(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        $request->validate([
            'brigade_id' => 'required|exists:brigades,id'
        ]);

        $application->assigned_brigade_id = $request->brigade_id;
        $application->status = 'assigned';
        $application->save();

        $brigade = Brigade::find($request->brigade_id);
        $brigade->status = 'busy';
        $brigade->save();

        return response()->json([
            'success' => true,
            'message' => 'Бригада назначена'
        ]);
    }
/**
 * Получить данные заявки для AJAX запросов
 */
public function getApiData($id)
{
    try {
        $application = Application::with(['user', 'brigade'])->findOrFail($id);

        // Проверка прав доступа
        if (Auth::user()->role === 'user' && $application->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Доступ запрещен'
            ], 403);
        }

        // Формируем данные для ответа
        $data = [
            'id' => $application->id,
            'type' => $application->type,
            'priority' => $application->priority,
            'status' => $application->status,
            'created_at' => $application->created_at->toISOString(),
            'contact_fio' => $application->contact_fio,
            'contact_phone' => $application->contact_phone,
            'contact_email' => $application->contact_email,
            'address' => $application->address,
            'description' => $application->description,
            'latitude' => $application->latitude,
            'longitude' => $application->longitude,
            'photos' => $application->photos,
            'assigned_brigade' => $application->brigade ? [
                'id' => $application->brigade->id,
                'name' => $application->brigade->name,
                'contacts' => $application->brigade->contacts
            ] : null,
            'status_history' => $application->status_history
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);

    } catch (\Exception $e) {
        \Log::error('Ошибка получения данных заявки: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Заявка не найдена'
        ], 404);
    }
}
}
