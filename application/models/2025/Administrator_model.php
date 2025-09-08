<?php
class Administrator_model extends CI_Model {

  public function get_all_balai()
   {
     return $this->db->distinct()->select('balai')->order_by('balai')->get('balai_provinsi')->result();
   }
   
  public function tambah_ke_semua_kota($item) {
    // Ambil semua provinsi & kota unik
    $this->db->distinct();
    $this->db->select('provinsi, kota');
    $query = $this->db->get('balai_provinsi')->result();

    $data_batch = [];
    foreach ($query as $row) {
      $data_batch[] = [
        'provinsi' => $row->provinsi,
        'kota'     => $row->kota,
        'items'    => $item,
        'harga'    => 0
      ];
    }

    // Masukkan dalam batch insert
    if (!empty($data_batch)) {
      $this->db->insert_batch('hsd_tenaga', $data_batch);
    }
  }
  
  public function get_subkat_dropdown($kategori) {
    $kategori = strtolower($kategori);
    $table = '';
    $field1 = 'subkat1';
    $field2 = 'subkat2';

    if ($kategori == 'smkk') {
        $table = 'hsd_smkk';
    } elseif ($kategori == 'pengujianteknis') {
        $table = 'hsd_pengujianteknis';
    } else {
        return [];
    }

    $this->db->select("DISTINCT $field1, $field2", false);
    $query = $this->db->get($table);
    return $query->result();
  }

  
  public function get_all_kota()
  {
    $this->db->distinct();
    $this->db->select('provinsi, kota');
    
    return $this->db->get('hsd_tenaga')->result(); // hsd_tenaga jadi referensi kota
  }

  public function insert_batch_items($tableName, $data)
  {
    return $this->db->insert_batch($tableName, $data);
  }
  
  public function get_data_by_kategori($kategori) {
    // $allowed = ['hsd_tenaga', 'hsd_alat', 'hsd_material', 'hsd_itempekerjaan', 'hsd_smkk', 'hsd_pengujianteknis', 'hsd_konsultansi'];
    $allowed = ['tenaga', 'alat', 'material', 'itempekerjaan', 'smkk', 'pengujianteknis', 'konsultansi'];
    $kategori = strtolower($kategori);
    if (!in_array($kategori, $allowed)) return [];

    $table = 'hsd_' . $kategori;
    return $this->db->select('id, items, kode, satuan')->get($table)->result();
  }
  
  // ======================================
    // SWITCH START
    
    public function get_all_users_with_kontrol() {
        $this->db->select('hsd_user.id, hsd_user.nama, hsd_user.email, 
                            hsd_kontrol.tenaga1, hsd_kontrol.tenaga2, hsd_kontrol.tenaga3, hsd_kontrol.tenaga4
                            ');
        $this->db->from('hsd_user');
        $this->db->where('status', 'admin');
        $this->db->join('hsd_kontrol', 'hsd_kontrol.id_user = hsd_user.id', 'left');
        return $this->db->get()->result();
    }
    
    // public function update_kontrol($id_user, $kolom, $nilai) {
    //     $this->db->where('id_user', $id_user);
    //     if ($this->db->get('hsd_kontrol')->num_rows() > 0) {
    //       return $this->db->update('hsd_kontrol', [$kolom => $nilai], ['id_user' => $id_user]);
    //     } else {
    //       return $this->db->insert('hsd_kontrol', ['id_user' => $id_user, $kolom => $nilai]);
    //     }
    // }
    
    public function get_periode() {
      return $this->db->get('hsd_periode')->result();
    }
    
    public function update_periode($data) {
      $this->db->empty_table('hsd_periode'); // hapus semua dulu
      return $this->db->insert_batch('hsd_periode', $data);
    }
    
    public function is_within_periode() {
      $now = date('Y-m-d');
      $this->db->where("start_date <= '$now'");
      $this->db->where("end_date >= '$now'");
      return $this->db->get('hsd_periode')->num_rows() > 0;
    }
    
    public function update_kontrol($id_user, $kolom, $nilai) {
      $manual_flag = $kolom . '_manual';
    
      $this->db->where('id_user', $id_user);
      if ($this->db->get('hsd_kontrol')->num_rows() > 0) {
        return $this->db->update('hsd_kontrol', [
          $kolom => $nilai,
          $manual_flag => 1
        ], ['id_user' => $id_user]);
      } else {
        return $this->db->insert('hsd_kontrol', [
          'id_user' => $id_user,
          $kolom => $nilai,
          $manual_flag => 1
        ]);
      }
    }
    
    public function auto_update_kontrol_by_date() {
      $now = date('Y-m-d');
      $periode = $this->db->get('hsd_periode')->result();
    
      // Default: semua kolom OFF
      $this->db->update('hsd_kontrol', [
        'tenaga1' => 0, 'tenaga2' => 0, 'tenaga3' => 0, 'tenaga4' => 0
      ]);
    
      // Cek setiap semester dan ON-kan jika masuk periode
      foreach ($periode as $p) {
        if ($now >= $p->start_date && $now <= $p->end_date) {
          $kolom = 'tenaga' . $p->semester;
          $this->db->update('hsd_kontrol', [$kolom => 1]);
        }
      }
    }



    
    // SWITCH END
  // ======================================

}
