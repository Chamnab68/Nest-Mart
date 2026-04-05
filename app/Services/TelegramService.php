<?php
namespace App\Services;

class TelegramService {
    protected $token;
    protected $chatId;

    public function __construct() {
        $this->token  = config('services.telegram.token');
        $this->chatId = config('services.telegram.chat_id');
    }

    public function send(string $message): void {
        if (!$this->token || !$this->chatId) return;

        $url  = "https://api.telegram.org/bot{$this->token}/sendMessage";
        $data = http_build_query([
            'chat_id'    => $this->chatId,
            'text'       => $message,
            'parse_mode' => 'HTML',
        ]);

        $context = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n".
                             "Content-Length: ".strlen($data)."\r\n",
                'content' => $data,
                'timeout' => 10,
            ],
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ],
        ]);

        try {
            file_get_contents($url, false, $context);
        } catch (\Exception $e) {}
    }
}