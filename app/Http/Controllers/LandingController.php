<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LandingController extends Controller
{
    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'mensagem' => ['required', 'string', 'max:1000'],
        ]);

        $lines = [
            "Nome: {$data['nome']}",
            "Email: {$data['email']}",
            'Telefone: ' . ($data['telefone'] ?? 'Não informado'),
            "Mensagem:\n{$data['mensagem']}",
        ];

        $body = implode("\n\n", $lines);

        Mail::raw($body, function ($message) use ($data) {
            $message->to('admin@vencify.com.br')
                ->subject('Contato - Landing Page Vencify')
                ->setReplyTo([$data['email'] => $data['nome']]);
        });

        return back()->with('contact_sent', true);
    }
}
