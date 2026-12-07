<?php

namespace App\Http\Controllers\Api;

use App\Models\Message;
use App\Http\Requests\StoreMessageRequest;

class MessageController extends BaseApiController
{
    /**
     * POST /api/portfolio/messages
     * Menyimpan pesan baru dari formulir kontak portofolio publik.
     * Mengembalikan status HTTP 201 Created jika berhasil, atau 422 jika gagal validasi.
     */
    public function store(StoreMessageRequest $request)
    {
        // Ambil data yang telah lolos validasi dan sanitasi
        $validated = $request->validated();

        $message = Message::create([
            'sender_name'  => $validated['sender_name'],
            'sender_email' => $validated['sender_email'],
            'subject'      => $validated['subject'] ?? 'Pesan dari Formulir Kontak Portofolio',
            'body'         => $validated['body'],
            'is_read'      => false,
        ]);

        return $this->sendResponse(
            $message,
            'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi saya.',
            201
        );
    }

    /**
     * GET /api/portfolio/messages (Terproteksi Sanctum)
     * Mengambil daftar pesan masuk dari portofolio
     */
    public function index()
    {
        $messages = Message::latest()->get();

        return $this->sendResponse(
            $messages,
            'Daftar pesan masuk berhasil diambil.',
            200,
            ['total' => $messages->count()]
        );
    }

    /**
     * PATCH /api/portfolio/messages/{id}/read (Terproteksi Sanctum)
     * Menandai pesan masuk sebagai sudah dibaca.
     */
    public function markAsRead($id)
    {
        $message = Message::find($id);

        if (!$message) {
            return $this->sendError('Pesan tidak ditemukan.', 404);
        }

        $message->update(['is_read' => true]);

        return $this->sendResponse($message, 'Pesan telah ditandai sudah dibaca.');
    }

    /**
     * DELETE /api/portfolio/messages/{id} (Terproteksi Sanctum)
     * Menghapus pesan masuk dari database.
     */
    public function destroy($id)
    {
        $message = Message::find($id);

        if (!$message) {
            return $this->sendError('Pesan tidak ditemukan.', 404);
        }

        $message->delete();

        return $this->sendResponse(null, 'Pesan berhasil dihapus.');
    }
}
