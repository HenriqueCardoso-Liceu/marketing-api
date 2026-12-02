<?php

namespace App\Http\Controllers;

use App\Models\ColDoremiMatriculas;
use App\Models\ColItaquaMatriculas;
use App\Models\ColLiceuSuzanoMatriculas;
use App\Models\ColPequenoPrincipeMatriculas;
use App\Services\MetaConversionsApiService;
use Illuminate\Http\Request;

class MatriculasController extends Controller
{
    public function __construct(
        private readonly MetaConversionsApiService $metaConversionsApiService,
    ) {
    }

    public function storeColItaqua(Request $request)
    {
        $validatedData = $request->validate([
            'responsible_name' => 'required|string|max:150',
            'mobile_phone' => 'required|string|max:25',
            'interest' => 'required|string|max:150',
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
            'utm_term' => 'nullable|string|max:255',
            'utm_content' => 'nullable|string|max:255',
            'referrer' => 'nullable|string|max:255',
            'landing_page' => 'nullable|string|max:255',
        ],[
            'responsible_name.required' => 'O campo "Nome do Responsável" é obrigatório.',
            'mobile_phone.required' => 'O campo "Telefone" é obrigatório.',
            'interest.required' => 'O campo "Série de interesse" é obrigatório.',
        ]);

        $matricula = ColItaquaMatriculas::create($validatedData);

        return response()->json(['message' => 'Cadastro registrado com sucesso!', 'lead' => $matricula], 201);
    }

    public function storeColDoremi(Request $request)
    {
        $validatedData = $request->validate([
            'responsible_name' => 'required|string|max:150',
            'mobile_phone' => 'required|string|max:25',
            'interest' => 'required|string|max:150',
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
            'utm_term' => 'nullable|string|max:255',
            'utm_content' => 'nullable|string|max:255',
            'referrer' => 'nullable|string|max:255',
            'landing_page' => 'nullable|string|max:255',
        ], [
            'responsible_name.required' => 'O campo "Nome do Responsável" é obrigatório.',
            'mobile_phone.required' => 'O campo "Telefone" é obrigatório.',
            'interest.required' => 'O campo "Série de interesse" é obrigatório.',
        ]);

        $matricula = ColDoremiMatriculas::create($validatedData);

        return response()->json(['message' => 'Cadastro registrado com sucesso!', 'lead' => $matricula], 201);
    }

    public function storeColPequenoPrincipe(Request $request)
    {
        $validatedData = $request->validate([
            'responsible_name' => 'required|string|max:150',
            'mobile_phone' => 'required|string|max:25',
            'interest' => 'required|string|max:150',
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
            'utm_term' => 'nullable|string|max:255',
            'utm_content' => 'nullable|string|max:255',
            'referrer' => 'nullable|string|max:255',
            'landing_page' => 'nullable|string|max:255',
        ], [
            'responsible_name.required' => 'O campo "Nome do Responsável" é obrigatório.',
            'mobile_phone.required' => 'O campo "Telefone" é obrigatório.',
            'interest.required' => 'O campo "Série de interesse" é obrigatório.',
        ]);

        $matricula = ColPequenoPrincipeMatriculas::create($validatedData);

        return response()->json(['message' => 'Cadastro registrado com sucesso!', 'lead' => $matricula], 201);
    }

    public function storeColLiceuSuzano(Request $request)
    {
        $validatedData = $request->validate([
            'responsible_name' => 'required|string|max:150',
            'mobile_phone' => 'required|string|max:25',
            'interest' => 'required|string|max:150',
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
            'utm_term' => 'nullable|string|max:255',
            'utm_content' => 'nullable|string|max:255',
            'referrer' => 'nullable|string|max:255',
            'landing_page' => 'nullable|string|max:255',
            // Usados só para o envio à API de Conversões da Meta; não são
            // colunas do model, então são removidos antes do create().
            'event_id' => 'nullable|string|max:64',
            'event_source_url' => 'nullable|string|max:255',
        ], [
            'responsible_name.required' => 'O campo "Nome do Responsável" é obrigatório.',
            'mobile_phone.required' => 'O campo "Telefone" é obrigatório.',
            'interest.required' => 'O campo "Série de interesse" é obrigatório.',
        ]);

        $eventId = $validatedData['event_id'] ?? null;
        $eventSourceUrl = $validatedData['event_source_url'] ?? $validatedData['landing_page'] ?? null;
        unset($validatedData['event_id'], $validatedData['event_source_url']);

        $matricula = ColLiceuSuzanoMatriculas::create($validatedData);

        $capiConfig = config('services.meta_capi.col-liceu-suzano');

        if ($eventId && $eventSourceUrl && !empty($capiConfig['access_token'])) {
            $this->metaConversionsApiService->sendLeadEvent(
                pixelId: $capiConfig['pixel_id'],
                accessToken: $capiConfig['access_token'],
                eventId: $eventId,
                eventSourceUrl: $eventSourceUrl,
                phone: $matricula->mobile_phone,
                name: $matricula->responsible_name,
                testEventCode: $capiConfig['test_event_code'] ?? null,
            );
        }

        return response()->json(['message' => 'Cadastro registrado com sucesso!', 'lead' => $matricula], 201);
    }
}
