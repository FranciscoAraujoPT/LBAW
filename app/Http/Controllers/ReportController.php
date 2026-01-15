<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;


class ReportController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validação (Garante que os nomes no 'name' do HTML batem certo aqui)
        $request->validate([
            'type'   => 'required|in:user,campaign,comment',
            'id'     => 'required|integer',
            'reason' => 'required|string|max:1000',
        ]);
    
        // 2. Preparar os dados base
        $data = [
            'reason'      => $request->reason,
            'report_date' => now(),
            'status'      => 'Pending',
            'id_reporter' => auth()->id(),
        ];
    
        try {
            // 3. Gravar na tabela correta
            if ($request->type === 'user') {
                \App\Models\UserReport::create(array_merge($data, [
                    'id_reported' => $request->id
                ]));
            } 
            elseif ($request->type === 'campaign') {
                \App\Models\CampaignReport::create(array_merge($data, [
                    'id_campaign' => $request->id
                ]));
            } 
            elseif ($request->type === 'comment') {
                \App\Models\CommentReport::create(array_merge($data, [
                    'id_comment' => $request->id
                ]));
            }
        
            return redirect()->back()->with('success', 'Denúncia enviada com sucesso!');
        
        } catch (\Exception $e) {
            // Se houver erro de base de dados, isto vai mostrar o erro no ecrã para debug
            return redirect()->back()->withErrors(['error' => 'Erro ao gravar: ' . $e->getMessage()]);
        }
    }
}
