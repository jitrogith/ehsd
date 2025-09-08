<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inputpengujianteknis_model extends CI_Model {

    public function get_rekap_per_balai()
    {
        $sql = "
            SELECT 
                u.balai,
                CONCAT(
                    SUM(CASE WHEN t.harga251 > 0 THEN 1 ELSE 0 END), '/', COUNT(t.harga251),
                    ' (', 
                    ROUND(SUM(CASE WHEN t.harga251 > 0 THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(t.harga251),0), 2),
                    '%)'
                ) AS periode1,

                CONCAT(
                    SUM(CASE WHEN t.harga252 > 0 THEN 1 ELSE 0 END), '/', COUNT(t.harga252),
                    ' (', 
                    ROUND(SUM(CASE WHEN t.harga252 > 0 THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(t.harga252),0), 2),
                    '%)'
                ) AS periode2,

                CONCAT(
                    SUM(CASE WHEN t.harga253 > 0 THEN 1 ELSE 0 END), '/', COUNT(t.harga253),
                    ' (', 
                    ROUND(SUM(CASE WHEN t.harga253 > 0 THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(t.harga253),0), 2),
                    '%)'
                ) AS periode3,

                CONCAT(
                    SUM(CASE WHEN t.harga254 > 0 THEN 1 ELSE 0 END), '/', COUNT(t.harga254),
                    ' (', 
                    ROUND(SUM(CASE WHEN t.harga254 > 0 THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(t.harga254),0), 2),
                    '%)'
                ) AS periode4,

                CONCAT(
                    (SUM(CASE WHEN t.harga251 > 0 THEN 1 ELSE 0 END)
                    + SUM(CASE WHEN t.harga252 > 0 THEN 1 ELSE 0 END)
                    + SUM(CASE WHEN t.harga253 > 0 THEN 1 ELSE 0 END)
                    + SUM(CASE WHEN t.harga254 > 0 THEN 1 ELSE 0 END)),
                    '/',
                    (COUNT(t.harga251) + COUNT(t.harga252) + COUNT(t.harga253) + COUNT(t.harga254)),
                    ' (',
                    ROUND(
                        (
                            (SUM(CASE WHEN t.harga251 > 0 THEN 1 ELSE 0 END)
                            + SUM(CASE WHEN t.harga252 > 0 THEN 1 ELSE 0 END)
                            + SUM(CASE WHEN t.harga253 > 0 THEN 1 ELSE 0 END)
                            + SUM(CASE WHEN t.harga254 > 0 THEN 1 ELSE 0 END)) * 100.0
                        ) / NULLIF((COUNT(t.harga251) + COUNT(t.harga252) + COUNT(t.harga253) + COUNT(t.harga254)),0), 
                    2),
                    '%)'
                ) AS total_periode

            FROM hsd_user u
            LEFT JOIN hsd_pengujianteknis t ON u.id_user = t.id_user
            WHERE u.status = 'admin'
            GROUP BY u.balai
            ORDER BY u.balai
        ";

        return $this->db->query($sql)->result();
    }
}
