-- 1. Semua user dengan role operator
SELECT id, name, role
FROM users
WHERE role = 'operator';

-- 2. Total kehadiran (status H) setiap user
SELECT u.id, u.name, COUNT(a.id) AS total_hadir
FROM users u
LEFT JOIN absensi a ON a.user_id = u.id AND a.status = 'H'
GROUP BY u.id, u.name
ORDER BY u.id;

-- 3. User yang tidak pernah hadir
SELECT u.id, u.name
FROM users u
WHERE NOT EXISTS (
    SELECT 1
    FROM absensi a
    WHERE a.user_id = u.id AND a.status = 'H'
);
