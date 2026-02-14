<?php

namespace App\Http\Controllers;

use App\Models\Email;
use App\Jobs\SendEmailJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class EmailController extends Controller
{
    public function index()
    {
        return view('emails.index');
    }

    /**
     * Muestra formulario para crear email.
     */
    public function create()
    {
        return view('emails.create');
    }

    /**
     * Guarda email con estado 'pending', lo relaciona al usuario autenticado
     * y lo encola para envío mediante un job.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'recipient' => 'required|email',
            'body' => 'required|string',
        ]);

        $email = Email::create([
            'subject' => $request->subject,
            'recipient' => $request->recipient,
            'body' => $request->body,
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        // Aquí encolamos el trabajo de envío
        SendEmailJob::dispatch($email);

        return redirect()->route('emails.index')->with('success', 'Email creado y encolado para envío.');
    }

    /**
     * Retorna DataTable de emails.
     * Si es admin, muestra todos; si no, solo los del usuario autenticado.
     */
    public function getData(Request $request)
    {
        if (Auth::user()->is_admin) {
            $emails = Email::with('user');
        } else {
            $emails = Email::where('user_id', Auth::id());
        }

        return DataTables::of($emails)
            ->addColumn('user_name', function ($email) {
                return $email->user->name ?? 'N/A';
            })
            ->addColumn('status_badge', function ($email) {
                $badge = $email->status === 'sent' ? 'success' : 'warning';
                $text = $email->status === 'sent' ? 'Enviado' : 'No enviado';
                return "<span class='badge bg-{$badge}'>{$text}</span>";
            })
            ->editColumn('created_at', function ($email) {
                return $email->created_at->format('d/m/Y H:i');
            })
            ->rawColumns(['status_badge'])
            ->make(true);
    }
}