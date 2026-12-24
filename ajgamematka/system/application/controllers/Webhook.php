<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Webhook extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Handle Webhook POST Requests
     */
    public function index() {
        // Allow only POST requests
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Method not allowed']));
        }

        // Read raw input
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        // Log file path
        $logFile = APPPATH . 'logs/webhook_log.txt';

        // Invalid JSON handling
        if (json_last_error() !== JSON_ERROR_NONE) {
            $errorMessage = json_last_error_msg();
            $logEntry = date('Y-m-d H:i:s') . " - ❌ Invalid JSON: $input | Error: $errorMessage" . PHP_EOL;
            file_put_contents($logFile, $logEntry, FILE_APPEND);

            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON', 'details' => $errorMessage]));
        }

        // Log valid request
        $logEntry = date('Y-m-d H:i:s') . " - ✅ Webhook Received: " . json_encode($data) . PHP_EOL;
        file_put_contents($logFile, $logEntry, FILE_APPEND);

        // --- Extract main fields ---
        $market_name   = $data['market_name'] ?? '';
        $refMarket_id  = $data['refMarket_id'] ?? '';
        $open_number   = $data['aankdo_open'] ?? '';
        $close_number  = $data['aankdo_close'] ?? '';
        $result_dec_date = $data['aankdo_date'] ?? '';

        if ($refMarket_id === '') {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => 'error',
                    'message' => 'refMarket_id missing'
                ]));
        }

        // --- Check if game exists ---
        $exists = $this->db->where('game_name', $market_name)->get('tb_games')->row();

        if (!$exists) {
            // Insert new game
            $insertData = [
                'game_name' => $market_name,
                'game_name_hindi' => $market_name,
                'open_time' => '00:00 AM',
                'open_time_sort' => '00:00:00',
                'close_time' => '00:00 AM',
                'status' => 1,
                'market_status' => 1,
                'refMarket_id' => $refMarket_id
            ];
            $this->db->insert('tb_games', $insertData);
            $insertStatus = 'added';
        } else {
            // Update existing game
            $updateData = [
                'status' => 1,
                'market_status' => 1,
                'refMarket_id' => $refMarket_id
            ];
            $this->db->where('game_name', $market_name)->update('tb_games', $updateData);
            $insertStatus = 'updated';
        }

        // --- Get Game ID ---
        $game = $this->db->where('game_name', $market_name)->get('tb_games')->row();
       
        $game_id = $game->game_id ?? null;

        if (!$game_id) {
            return $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Failed to get game_id']));
        }

        // --- Check if result already exists ---
        $result_entry = $this->db
            ->where('result_date', $result_dec_date)
            ->where('game_id', $game_id)
            ->get('tb_game_result_history')
            ->row();

        // --- Perform API calls based on entry existence ---
        if (!$result_entry) {
            // ✅ Existing entry → OPEN data process
            $id = $result_entry->id ?? '';
            $response1 = $this->sendCurlRequest('https://krishnamatka.shop/save-open-data', [
                'open_number' => $open_number,
                'game_id' => $game_id,
                'result_dec_date' => $result_dec_date,
                'id' => $id
            ]);
            $response2 = $this->sendCurlRequest('https://krishnamatka.shop/decleare-open-data', [
                'game_id' => $game_id,
                'result_dec_date' => $result_dec_date
            ]);
            $action = 'open';
        } else {
            // 🚀 No entry → CLOSE data process
            $response1 = $this->sendCurlRequest('https://krishnamatka.shop/save-close-data', [
                'close_number' => $close_number,
                'game_id' => $game_id,
                'id' => '',
                'result_dec_date' => $result_dec_date
            ]);
            $response2 = $this->sendCurlRequest('https://krishnamatka.shop/decleare-close-data', [
                'game_id' => $game_id,
                'result_dec_date' => $result_dec_date
            ]);
            $action = 'close';
        }

        // Log cURL responses
        $logEntry = date('Y-m-d H:i:s') . " - 🔁 Action: $action | Response1: $response1 | Response2: $response2" . PHP_EOL;
        file_put_contents($logFile, $logEntry, FILE_APPEND);

        // Return final JSON response
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'success',
                'action' => $action,
                'insert_status' => $insertStatus,
                'received' => $data,
                'response_save' => $response1,
                'response_declare' => $response2
            ]));
    }

    /**
     * Helper function to send POST requests using cURL
     */
    private function sendCurlRequest($url, $postData) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_HTTPHEADER => [
                // ⚠️ Move this cookie to config or .env if needed
                'Cookie: ci_session=98012d662485f6fd6035e57f228606946b96ea34'
            ]
        ]);
        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $response = 'cURL Error: ' . curl_error($curl);
        }
        curl_close($curl);
        return $response;
    }
}
