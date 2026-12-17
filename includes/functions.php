<?php
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . ($path !== '' ? '/' . ltrim($path, '/') : '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Your form session expired. Please go back and try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        flash('error', 'Please sign in to access the admin area.');
        redirect('admin/login.php');
    }
}

function sri_lanka_now(): DateTimeImmutable
{
    return new DateTimeImmutable('now', new DateTimeZone(APP_TIMEZONE));
}

function format_time(string $time): string
{
    return date('h:i A', strtotime($time));
}

function status_label(string $status): string
{
    return match ($status) {
        'booked' => 'Booked',
        'unavailable' => 'Unavailable',
        default => 'Available',
    };
}

function active_booking_for_slot(PDO $pdo, int $slotId): ?array
{
    $stmt = $pdo->prepare("SELECT b.*, ps.start_time, ps.end_time, pd.presentation_date
        FROM bookings b
        JOIN time_slots ps ON ps.id = b.slot_id
        JOIN presentation_dates pd ON pd.id = ps.presentation_date_id
        WHERE b.slot_id = ? AND b.status = 'confirmed' LIMIT 1");
    $stmt->execute([$slotId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function get_day_slots(PDO $pdo, string $date): array
{
    $stmt = $pdo->prepare("SELECT ts.*, b.id AS booking_id, b.group_number, b.project_name
        FROM time_slots ts
        JOIN presentation_dates pd ON pd.id = ts.presentation_date_id
        LEFT JOIN bookings b ON b.slot_id = ts.id AND b.status = 'confirmed'
        WHERE pd.presentation_date = ?
        ORDER BY ts.start_time");
    $stmt->execute([$date]);
    return $stmt->fetchAll();
}

function get_live_slots(PDO $pdo, string $date): array
{
    $slots = get_day_slots($pdo, $date);
    $now = sri_lanka_now()->format('H:i:s');
    $currentIndex = null;
    foreach ($slots as $i => $slot) {
        if ($slot['start_time'] <= $now && $slot['end_time'] > $now) {
            $currentIndex = $i;
            break;
        }
    }

    if ($currentIndex !== null) {
        return [
            'previous' => $currentIndex > 0 ? $slots[$currentIndex - 1] : null,
            'current' => $slots[$currentIndex],
            'next' => $slots[$currentIndex + 1] ?? null,
        ];
    }

    $previous = null;
    $next = null;
    foreach ($slots as $slot) {
        if ($slot['end_time'] <= $now) {
            $previous = $slot;
        } elseif ($slot['start_time'] > $now && $next === null) {
            $next = $slot;
        }
    }
    return ['previous' => $previous, 'current' => null, 'next' => $next];
}

function group_label(?array $slot): string
{
    if (!$slot) return 'No slot';
    if (($slot['status'] ?? '') === 'unavailable') return 'Unavailable';
    if (empty($slot['booking_id'])) return 'Not booked';
    return 'Group ' . $slot['group_number'];
}


/**
 * Return the selected slot and its immediate chronological neighbours
 * on the same presentation date.
 */
function get_adjacent_slots(PDO $pdo, int $slotId): array
{
    $stmt = $pdo->prepare("SELECT ts.id, ts.start_time, ts.end_time, ts.status,
            pd.presentation_date, b.id AS booking_id, b.group_number, b.project_name
        FROM time_slots ts
        JOIN presentation_dates pd ON pd.id = ts.presentation_date_id
        LEFT JOIN bookings b ON b.slot_id = ts.id AND b.status = 'confirmed'
        WHERE ts.presentation_date_id = (
            SELECT presentation_date_id FROM time_slots WHERE id = ?
        )
        ORDER BY ts.start_time, ts.id");
    $stmt->execute([$slotId]);
    $slots = $stmt->fetchAll();

    foreach ($slots as $index => $slot) {
        if ((int)$slot['id'] === $slotId) {
            return [
                'previous' => $slots[$index - 1] ?? null,
                'current' => $slot,
                'next' => $slots[$index + 1] ?? null,
            ];
        }
    }
    return ['previous' => null, 'current' => null, 'next' => null];
}
