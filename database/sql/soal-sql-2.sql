SELECT
    u.id,
    u.name,
    SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) AS hadir,
    SUM(CASE WHEN a.status = 'I' THEN 1 ELSE 0 END) AS izin,
    SUM(CASE WHEN a.status = 'TK' THEN 1 ELSE 0 END) AS tanpa_keterangan
FROM users u
LEFT JOIN absensi a ON a.user_id = u.id
GROUP BY u.id, u.name
ORDER BY u.id;
