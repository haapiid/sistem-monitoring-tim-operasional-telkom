<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sector extends MY_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Sector_model'); // Load model sektor
  }

  public function index()
  {
    $data['judul'] = 'Sektor';
    $data['sektor'] = $this->Sector_model->get_all_sektor();

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar');
    $this->load->view('admin/sector/index', $data);
    $this->load->view('templates/footer');
  }

  public function insert()
  {
    $sektor = $this->input->post('sektor');
    if (!empty($sektor)) {
      $data = [
        ['sektor' => $sektor]
      ];

      if ($this->Sector_model->insert_bacth($data)) {
        $this->session->set_flashdata('message', 'Data sektor berhasil ditambahkan!');
      } else {
        $this->session->set_flashdata('error', 'Gagal menambahkan sektor.');
      }
    } else {
      $this->session->set_flashdata('error', 'Nama sektor tidak boleh kosong.');
    }

    redirect('sector');
  }

  public function delete()
  {
    $id = $this->input->post('id');

    if (is_numeric($id)) {
      if ($this->Sector_model->delete_sektor($id)) {
        echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus.']);
      } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus data.']);
      }
    } else {
      echo json_encode(['success' => false, 'message' => 'ID sektor tidak valid.']);
    }
  }

  public function search()
  {
    $search = $this->input->get('search');
    $data['sektor'] = $this->Sector_model->get_sektor_by_search($search);

    $this->load->view('templates/header', ['judul' => 'Pencarian Sektor']);
    $this->load->view('templates/sidebar');
    $this->load->view('admin/sector/index', $data);
    $this->load->view('templates/footer');
  }

  public function get_sector_by_id($id)
  {
    $data = $this->Sector_model->getSectorById($id);
    echo json_encode($data);
  }

  // Proses update sektor
  public function update_sector()
  {
    $id = $this->input->post('id');
    $sektor = $this->input->post('sektor');

    $data = ['sektor' => $sektor];

    $update = $this->Sector_model->updateSector($id, $data);

    if ($update) {
      echo json_encode(['status' => 'success', 'message' => 'Sektor berhasil diperbarui']);
    } else {
      echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui sektor']);
    }
  }
  public function get_sector($id)
  {
    $this->load->model('Sector_model');
    $data = $this->Sector_model->getSectorById($id);

    if ($data) {
      echo json_encode($data);
    } else {
      echo json_encode(["id" => "", "sektor" => ""]); // Agar tidak undefined
    }
  }
}
