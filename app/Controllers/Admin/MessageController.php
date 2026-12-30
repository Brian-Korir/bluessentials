<?php

class AdminMessageController
{
    public function index(): void
    {
        require_admin();

        $messages = db()->query(
            'SELECT * FROM contact_messages ORDER BY is_read ASC, created_at DESC, id DESC'
        )->fetchAll();

        $unreadCount = 0;
        foreach ($messages as $message) {
            if ((int) $message['is_read'] === 0) {
                $unreadCount++;
            }
        }

        render('admin/messages/index', [
            'pageTitle' => 'Messages',
            'adminSection' => 'messages',
            'messages' => $messages,
            'unreadCount' => $unreadCount,
        ], 'admin');
    }

    public function show(string $id): void
    {
        require_admin();
        $message = $this->findOrFail((int) $id);

        if ((int) $message['is_read'] === 0) {
            $stmt = db()->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?');
            $stmt->execute([(int) $message['id']]);
            $message['is_read'] = 1;
        }

        render('admin/messages/show', [
            'pageTitle' => 'Message from ' . $message['name'],
            'adminSection' => 'messages',
            'message' => $message,
        ], 'admin');
    }

    public function toggleRead(string $id): void
    {
        require_admin();
        $message = $this->findOrFail((int) $id);
        $newState = (int) $message['is_read'] === 1 ? 0 : 1;

        $stmt = db()->prepare('UPDATE contact_messages SET is_read = ? WHERE id = ?');
        $stmt->execute([$newState, (int) $message['id']]);

        flash('success', $newState === 1 ? 'Message marked as read.' : 'Message marked as unread.', 'inline');
        redirect('/admin/messages');
    }

    public function destroy(string $id): void
    {
        require_admin();
        $message = $this->findOrFail((int) $id);

        $stmt = db()->prepare('DELETE FROM contact_messages WHERE id = ?');
        $stmt->execute([(int) $message['id']]);

        flash('success', 'The message from “' . $message['name'] . '” was deleted.');
        redirect('/admin/messages');
    }

    private function findOrFail(int $id): array
    {
        $stmt = db()->prepare('SELECT * FROM contact_messages WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $message = $stmt->fetch();
        if (!$message) {
            abort(404, 'That message could not be found.');
        }
        return $message;
    }
}
