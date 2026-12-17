<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function products(): View
    {
        return view('pages.products');
    }

    public function classics(): View
    {
        return view('pages.classics');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request): JsonResponse|RedirectResponse
    {
        // Native Honeypot anti-spam check (silently accept bots without storing spam)
        if ($request->filled('website')) {
            return $request->expectsJson()
                ? response()->json(['ok' => true, 'message' => 'Recebemos sua solicitação!'])
                : back()->with('status', 'Recebemos sua solicitação!');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:40'],
            'vehicle' => ['nullable', 'string', 'max:120'],
            'service' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'name.required' => 'Por favor, informe seu nome.',
            'name.min' => 'Informe um nome válido.',
            'phone.required' => 'Por favor, informe seu telefone ou WhatsApp.',
            'phone.min' => 'Informe um telefone válido com DDD.',
            'message.required' => 'Descreva brevemente o sintoma ou serviço desejado.',
            'message.min' => 'Escreva um pouco mais de detalhes sobre sua necessidade.',
        ]);

        ContactMessage::create([
            ...$validated,
            'ip_address' => $request->ip(),
        ]);

        $msg = 'Solicitação enviada com sucesso! Nossa equipe técnica da Multi-Transmissão retornará em breve.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $msg,
            ]);
        }

        return back()->with('status', $msg);
    }

    public function sitemap(): Response
    {
        $urls = [
            route('home'),
            route('services'),
            route('about'),
            route('products'),
            route('classics'),
            route('contact'),
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>' . htmlspecialchars($url, ENT_XML1) . '</loc><changefreq>weekly</changefreq></url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
