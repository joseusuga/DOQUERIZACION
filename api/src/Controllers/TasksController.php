<?php
namespace App\Controllers;

use App\Database;

class TasksController {
  public static function list(int $userId) {
    $pdo = Database::conn();
    $stmt = $pdo->prepare('SELECT id, title, done, created_at FROM tasks WHERE user_id=? ORDER BY id ASC');
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
  }

  public static function create(int $userId, array $body) {
    $title = $body['title'] ?? null;
    if (!$title) {
      http_response_code(400);
      return ['error' => 'title es requerido'];
    }
    $pdo = Database::conn();
    $stmt = $pdo->prepare('INSERT INTO tasks (title, user_id) VALUES (?,?)');
    $stmt->execute([$title, $userId]);
    $id = (int)$pdo->lastInsertId();
    return ['id' => $id, 'title' => $title, 'done' => 0];
  }

  public static function update(int $userId, int $id, array $body) {
    $pdo = Database::conn();
    $stmt = $pdo->prepare('SELECT id, title, done, user_id FROM tasks WHERE id=?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found || (int)$found['user_id'] !== $userId) {
      http_response_code(404);
      return ['error' => 'No encontrada'];
    }
    $title = array_key_exists('title', $body) ? $body['title'] : $found['title'];
    $done = array_key_exists('done', $body) ? (int)(!!$body['done']) : (int)$found['done'];

    $upd = $pdo->prepare('UPDATE tasks SET title=?, done=? WHERE id=?');
    $upd->execute([$title, $done, $id]);
    return ['id' => $id, 'title' => $title, 'done' => $done];
  }

  public static function delete(int $userId, int $id) {
    $pdo = Database::conn();
    $stmt = $pdo->prepare('SELECT id, user_id FROM tasks WHERE id=?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found || (int)$found['user_id'] !== $userId) {
      http_response_code(404);
      return ['error' => 'No encontrada'];
    }
    $pdo->prepare('DELETE FROM tasks WHERE id=?')->execute([$id]);
    http_response_code(204);
    return null;
  }
}
