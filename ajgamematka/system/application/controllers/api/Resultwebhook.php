<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Automatic Result Webhook Controller (matka-result-api.com)
 *
 * Saves incoming Maharashtra (Main) & Delhi (Gali-Disawar) results automatically
 * into the result history tables WITHOUT auto-declaring winner payouts.
 * Payout / winner declaration remains manual from the Admin Panel.
 */
class Resultwebhook extends CI_Controller
{
    // Shared secret token appended to webhook URLs to block unauthorized requests
    private const WEBHOOK_SECRET = 'km_res_9x4k2m7p';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        date_default_timezone_set('Asia/Kolkata');
    }

    /**
     * Maharashtra (Main) Market Webhook
     * URL: /api/maharashtra-market-callback/{secret}
     *
     * Expected POST JSON:
     * {
     *   "marketName": "SITA MORNING",
     *   "resultDate": "2026-06-30",
     *   "apiOpenPana": "223",
     *   "apiOpenDigit": "7",
     *   "apiClosePana": "680",
     *   "apiCloseDigit": "6"
     * }
     */
    public function maharashtraMarketCallback($token = null)
    {
        if (!$this->authorizeRequest($token)) {
            return $this->jsonResponse(401, array(
                'status' => false,
                'message' => 'Unauthorized webhook request'
            ));
        }

        // Allow GET / HEAD / empty POST for "Check Now" connectivity verification
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse(200, array(
                'status' => true,
                'message' => 'Maharashtra market webhook is active'
            ));
        }

        $payload = $this->readPayload();
        $this->logWebhook('MAHARASHTRA', $payload);

        if (empty($payload) || empty($payload['marketName'])) {
            return $this->jsonResponse(200, array(
                'status' => true,
                'message' => 'Webhook reachable (no marketName in test payload)'
            ));
        }

        $marketName = trim((string)$payload['marketName']);
        $resultDate = $this->parseResultDate(isset($payload['resultDate']) ? $payload['resultDate'] : '');
        $openPana = $this->sanitizePana(isset($payload['apiOpenPana']) ? $payload['apiOpenPana'] : '');
        $closePana = $this->sanitizePana(isset($payload['apiClosePana']) ? $payload['apiClosePana'] : '');

        if ($openPana === '' && $closePana === '') {
            return $this->jsonResponse(200, array(
                'status' => true,
                'ignored' => true,
                'message' => 'No valid 3-digit open or close pana provided'
            ));
        }

        $game = $this->findGameByName('tb_games', $marketName);
        if (!$game) {
            $this->logWebhook('MAHARASHTRA_UNMATCHED', array(
                'marketName' => $marketName,
                'resultDate' => $resultDate
            ));
            return $this->jsonResponse(200, array(
                'status' => true,
                'ignored' => true,
                'message' => 'Market not configured in system: ' . $marketName
            ));
        }

        $existing = $this->db
            ->where('game_id', $game->game_id)
            ->where('result_date', $resultDate)
            ->get('tb_game_result_history')
            ->row();

        if (!$existing) {
            $insertData = array(
                'game_id' => (int)$game->game_id,
                'result_date' => $resultDate,
                'open_decleare_date' => '0000-00-00 00:00:00',
                'close_decleare_date' => '0000-00-00 00:00:00',
                'open_number' => $openPana,
                'close_number' => $closePana,
                'open_decleare_status' => 0,
                'close_decleare_status' => 0,
                'open_result_token' => '',
                'close_result_token' => ''
            );
            $this->db->insert('tb_game_result_history', $insertData);

            return $this->jsonResponse(200, array(
                'status' => true,
                'action' => 'inserted',
                'game_id' => (int)$game->game_id,
                'game_name' => $game->game_name,
                'result_date' => $resultDate,
                'open_number' => $openPana,
                'close_number' => $closePana
            ));
        }

        // Row already exists — never overwrite already-declared results
        $updateData = array();
        if ($openPana !== '' && (int)$existing->open_decleare_status === 0) {
            $updateData['open_number'] = $openPana;
        }
        if ($closePana !== '' && (int)$existing->close_decleare_status === 0) {
            $updateData['close_number'] = $closePana;
        }

        if (empty($updateData)) {
            return $this->jsonResponse(200, array(
                'status' => true,
                'action' => 'skipped_already_declared',
                'game_id' => (int)$game->game_id,
                'game_name' => $game->game_name,
                'result_date' => $resultDate
            ));
        }

        $this->db
            ->where('id', $existing->id)
            ->update('tb_game_result_history', $updateData);

        return $this->jsonResponse(200, array(
            'status' => true,
            'action' => 'updated',
            'game_id' => (int)$game->game_id,
            'game_name' => $game->game_name,
            'result_date' => $resultDate,
            'updated_fields' => $updateData
        ));
    }

    /**
     * Delhi (Gali-Disawar) Market Webhook
     * URL: /api/delhi-market-callback/{secret}
     *
     * Expected POST JSON:
     * {
     *   "marketName": "DISAWER",
     *   "resultDate": "2026-06-30",
     *   "jodi": "40"
     * }
     */
    public function delhiMarketCallback($token = null)
    {
        if (!$this->authorizeRequest($token)) {
            return $this->jsonResponse(401, array(
                'status' => false,
                'message' => 'Unauthorized webhook request'
            ));
        }

        // Allow GET / HEAD / empty POST for "Check Now" connectivity verification
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse(200, array(
                'status' => true,
                'message' => 'Delhi market webhook is active'
            ));
        }

        $payload = $this->readPayload();
        $this->logWebhook('DELHI', $payload);

        if (empty($payload) || empty($payload['marketName'])) {
            return $this->jsonResponse(200, array(
                'status' => true,
                'message' => 'Webhook reachable (no marketName in test payload)'
            ));
        }

        $marketName = trim((string)$payload['marketName']);
        $resultDate = $this->parseResultDate(isset($payload['resultDate']) ? $payload['resultDate'] : '');
        $jodi = $this->sanitizeJodi(isset($payload['jodi']) ? $payload['jodi'] : '');

        if ($jodi === '') {
            return $this->jsonResponse(200, array(
                'status' => true,
                'ignored' => true,
                'message' => 'No valid 2-digit jodi provided'
            ));
        }

        $game = $this->findGameByName('tb_gali_disswar_games', $marketName);
        if (!$game) {
            $this->logWebhook('DELHI_UNMATCHED', array(
                'marketName' => $marketName,
                'resultDate' => $resultDate
            ));
            return $this->jsonResponse(200, array(
                'status' => true,
                'ignored' => true,
                'message' => 'Delhi market not configured in system: ' . $marketName
            ));
        }

        $existing = $this->db
            ->where('game_id', $game->game_id)
            ->where('result_date', $resultDate)
            ->get('tb_gali_disswar_game_result_history')
            ->row();

        if (!$existing) {
            $insertData = array(
                'game_id' => (int)$game->game_id,
                'result_date' => $resultDate,
                'open_decleare_date' => '0000-00-00 00:00:00',
                'close_decleare_date' => '0000-00-00 00:00:00',
                'open_number' => $jodi,
                'close_number' => '',
                'open_decleare_status' => 0,
                'close_decleare_status' => 0,
                'open_result_token' => ''
            );
            $this->db->insert('tb_gali_disswar_game_result_history', $insertData);

            return $this->jsonResponse(200, array(
                'status' => true,
                'action' => 'inserted',
                'game_id' => (int)$game->game_id,
                'game_name' => $game->game_name,
                'result_date' => $resultDate,
                'open_number' => $jodi
            ));
        }

        if ((int)$existing->open_decleare_status === 1) {
            return $this->jsonResponse(200, array(
                'status' => true,
                'action' => 'skipped_already_declared',
                'game_id' => (int)$game->game_id,
                'game_name' => $game->game_name,
                'result_date' => $resultDate
            ));
        }

        $this->db
            ->where('id', $existing->id)
            ->update('tb_gali_disswar_game_result_history', array(
                'open_number' => $jodi
            ));

        return $this->jsonResponse(200, array(
            'status' => true,
            'action' => 'updated',
            'game_id' => (int)$game->game_id,
            'game_name' => $game->game_name,
            'result_date' => $resultDate,
            'open_number' => $jodi
        ));
    }

    /**
     * View recent webhook logs (secret-protected)
     * URL: /api/result-webhook-logs/{secret}
     */
    public function viewLogs($token = null)
    {
        if (!$this->authorizeRequest($token)) {
            return $this->jsonResponse(401, array(
                'status' => false,
                'message' => 'Unauthorized'
            ));
        }

        $logFile = APPPATH . 'logs/result_webhook.log';
        if (!file_exists($logFile)) {
            return $this->jsonResponse(200, array(
                'status' => true,
                'count' => 0,
                'logs' => array(),
                'message' => 'No webhook callbacks received yet.'
            ));
        }

        $lines = @file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) {
            $lines = array();
        }
        $recent = array_slice($lines, -50);

        return $this->jsonResponse(200, array(
            'status' => true,
            'count' => count($recent),
            'logs' => array_reverse($recent)
        ));
    }

    /**
     * Validate webhook secret via path segment, ?key= query param, or X-Webhook-Secret header
     */
    private function authorizeRequest($pathToken = null)
    {
        if (self::WEBHOOK_SECRET === '') {
            return true;
        }

        $provided = '';
        if (!empty($pathToken)) {
            $provided = trim((string)$pathToken);
        } elseif (!empty($_GET['key'])) {
            $provided = trim((string)$_GET['key']);
        } elseif (!empty($_SERVER['HTTP_X_WEBHOOK_SECRET'])) {
            $provided = trim((string)$_SERVER['HTTP_X_WEBHOOK_SECRET']);
        }

        return $provided !== '' && hash_equals(self::WEBHOOK_SECRET, $provided);
    }

    /**
     * Parse raw JSON body or fallback to $_POST
     */
    private function readPayload()
    {
        $raw = file_get_contents('php://input');
        if ($raw !== false && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        return is_array($_POST) ? $_POST : array();
    }

    /**
     * Match incoming marketName against active games in DB with spelling normalization
     * (e.g. TIME BAZAR <-> TIME BAJAR, MAIN BAZAR <-> MAIN BAJAR, DISAWER <-> DESAWAR)
     */
    private function findGameByName($table, $incomingName)
    {
        $games = $this->db
            ->select('game_id, game_name')
            ->where('status', 1)
            ->get($table)
            ->result();

        if (empty($games)) {
            return null;
        }

        $targetExact = $this->cleanSpaces($incomingName);
        $targetNorm = $this->normalizeMarketName($incomingName);

        // Pass 1: exact case-insensitive match
        foreach ($games as $g) {
            if ($this->cleanSpaces($g->game_name) === $targetExact) {
                return $g;
            }
        }

        // Pass 2: normalized spelling match
        foreach ($games as $g) {
            if ($this->normalizeMarketName($g->game_name) === $targetNorm) {
                return $g;
            }
        }

        return null;
    }

    private function cleanSpaces($str)
    {
        return strtoupper(preg_replace('/\s+/', ' ', trim((string)$str)));
    }

    private function normalizeMarketName($name)
    {
        $n = $this->cleanSpaces($name);
        $n = str_replace(array('-', '_', '.'), ' ', $n);
        $n = preg_replace('/\s+/', ' ', trim($n));

        // Common Matka spelling variations
        $replacements = array(
            'BAZAAR' => 'BAJAR',
            'BAZAR' => 'BAJAR',
            'DISAWER' => 'DISAWAR',
            'DESAWER' => 'DISAWAR',
            'DESAWAR' => 'DISAWAR',
            'GAZIABAD' => 'GHAZIABAD',
            'FRIDABAD' => 'FARIDABAD',
            'SHREE' => 'SHRI',
            'SHREEDEVI' => 'SRIDEVI',
            'SHRIDEVI' => 'SRIDEVI',
            'RAJDHANI' => 'RAJDHANI',
        );

        foreach ($replacements as $from => $to) {
            $n = str_replace($from, $to, $n);
        }

        return $n;
    }

    /**
     * Parse YYYY-MM-DD or DD-MM-YYYY into Y-m-d
     */
    private function parseResultDate($rawDate)
    {
        $d = trim((string)$rawDate);
        if ($d === '') {
            return date('Y-m-d');
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) {
            return $d;
        }
        if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $d, $m)) {
            return $m[3] . '-' . $m[2] . '-' . $m[1];
        }
        $ts = strtotime($d);
        return $ts ? date('Y-m-d', $ts) : date('Y-m-d');
    }

    private function sanitizePana($val)
    {
        $v = trim((string)$val);
        return preg_match('/^\d{3}$/', $v) ? $v : '';
    }

    private function sanitizeJodi($val)
    {
        $v = trim((string)$val);
        return preg_match('/^\d{2}$/', $v) ? $v : '';
    }

    private function logWebhook($type, $data)
    {
        $line = '[' . date('Y-m-d H:i:s') . '] [' . $type . '] ' . json_encode($data) . PHP_EOL;
        $logFile = APPPATH . 'logs/result_webhook.log';
        @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    }

    private function jsonResponse($httpCode, $data)
    {
        $this->output
            ->set_status_header($httpCode)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }
}
