<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LocalPartnerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class McpController extends Controller
{
    private const PROTOCOL_VERSION = '2025-11-25';

    public function __invoke(Request $request, LocalPartnerService $partners): JsonResponse
    {
        $message = $request->json()->all();
        $id = $message['id'] ?? null;
        $method = $message['method'] ?? null;
        $params = $message['params'] ?? [];

        if (($message['jsonrpc'] ?? null) !== '2.0' || ! is_string($method)) {
            return $this->error($id, -32600, 'Invalid JSON-RPC request.');
        }

        // JSON-RPC notifications do not receive a response body.
        if (! array_key_exists('id', $message)) {
            return response()->json(null, 202);
        }

        if (! is_array($params)) {
            return $this->error($id, -32602, 'Invalid params.');
        }

        return match ($method) {
            'initialize' => response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => [
                    'protocolVersion' => self::PROTOCOL_VERSION,
                    'capabilities' => ['tools' => new \stdClass],
                    'serverInfo' => [
                        'name' => 'com.vumbiventures.travel',
                        'title' => 'Vumbi Ventures Travel',
                        'version' => '1.0.0',
                    ],
                ],
            ]),
            'ping' => $this->result($id, new \stdClass),
            'tools/list' => $this->result($id, [
                'tools' => [[
                    'name' => 'search_vumbi_trip_packages',
                    'title' => 'Search Vumbi Ventures trip packages',
                    'description' => 'Search active partner trip packages by destination or location. Returns package titles, locations, listed prices in Kenyan shillings (KES), and links to package details. This tool does not book trips or submit enquiries.',
                    'inputSchema' => [
                        'type' => 'object',
                        'properties' => [
                            'query' => [
                                'type' => 'string',
                                'description' => 'Destination or location, such as Maasai Mara, Nakuru, or Diani Beach.',
                                'minLength' => 2,
                                'maxLength' => 100,
                            ],
                        ],
                        'required' => ['query'],
                        'additionalProperties' => false,
                    ],
                ]],
            ]),
            'tools/call' => $this->callTool($id, $params, $partners),
            default => $this->error($id, -32601, 'Method not found.'),
        };
    }

    private function callTool(mixed $id, array $params, LocalPartnerService $partners): JsonResponse
    {
        if (($params['name'] ?? null) !== 'search_vumbi_trip_packages') {
            return $this->error($id, -32602, 'Unknown tool.');
        }

        $query = $params['arguments']['query'] ?? null;
        if (! is_string($query) || mb_strlen(trim($query)) < 2 || mb_strlen(trim($query)) > 100) {
            return $this->error($id, -32602, 'Provide a destination query between 2 and 100 characters.');
        }

        $packages = collect($partners->getPackages(trim($query), 10))
            ->map(fn (array $package) => [
                'title' => $package['title'] ?? null,
                'location' => $package['location'] ?? null,
                'priceKES' => $package['price'] ?? null,
                'url' => ! empty($package['slug']) ? url('/tours/' . rawurlencode($package['slug'])) : null,
            ])->values()->all();

        $text = json_encode($packages, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $this->result($id, [
            'content' => [['type' => 'text', 'text' => $text ?: '[]']],
            'structuredContent' => ['packages' => $packages],
        ]);
    }

    private function result(mixed $id, mixed $result): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result]);
    }

    private function error(mixed $id, int $code, string $message): JsonResponse
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id' => $id,
            'error' => ['code' => $code, 'message' => $message],
        ], 200);
    }
}
