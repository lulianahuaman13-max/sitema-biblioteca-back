<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Loan;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $limit)
    {
        $this->checkLoans();

        $userId = $request->header('userId');

        $notifications = Notification::where('user_id', $userId)
        ->orderBy('id', 'DESC')->limit($limit)->get();

        $message = '';
        foreach($notifications as $notification) {
            if($notification->state == 0) {
                $message = 'Hay nuevas notificaciones sin leer.';
                break;
            }
        }

        return [
            'data' => $notifications,
            'message' => $message
        ];
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $notifications = Notification::query();
        foreach($request->notifications as $notification) {
            $notifications->orWhere('id', '=', $notification['id']);
        }

        $notifications = $notifications->get();
        foreach($notifications as $notification) {
            $notification->state = 1;
            $notification->save();
        }

        return [
            'data' => $notifications,
            'message' => 'Estado actualizado de las notificaciones.'
        ];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    private function checkLoans()
    {
        $data = Loan::where('state', 0)
        ->whereDate('return_date', '<', Carbon::today())->get();

        foreach($data as $item) {
            $item->state = 2;
            $item->save();

            $book = $item->book;
            $student = $item->student;

            $dody = "<p><b>Estudiante:</b> {$student->name} {$student->last_name}</p>";
            if($student->phone)
                $dody .= "<p><b>Teléfono:</b> {$student->phone}</p>";
            $dody .= "<p><b>Libro:</b> {$book->name}</p>";
            $dody .= "<p><b>Cantidad:</b> {$item->quantity}</p>";
            $dody .= "<p><b>Fecha de devolución:</b> {$item->return_date}</p>";
            
            sendNewNotificationAllUser(
                'Devolución vencida',
                $dody,
                '/admin/reportes'
            );
        }
    }
}