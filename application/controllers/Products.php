<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Product_model');
    }

    public function index()
    {
        $data['products'] = $this->Product_model->getAll();
        $this->load->view('products/index', $data);
    }

    public function create()
    {
        if ($this->input->post()) {
            $data = [
                'name' => $this->input->post('name'),
                'price' => $this->input->post('price'),
                'category' => $this->input->post('category')
            ];
            $this->Product_model->insert($data);
            $this->session->set_flashdata('success', 'Product created successfully');
            redirect('products');
        }
        $this->load->view('products/form');
    }

    public function edit($id)
    {
        $data['product'] = $this->Product_model->getById($id);

        if (!$data['product']) {
            show_404();
        }

        if ($this->input->post()) {
            $updateData = [
                'name' => $this->input->post('name'),
                'price' => $this->input->post('price'),
                'category' => $this->input->post('category')
            ];
            $this->Product_model->update($id, $updateData);
            $this->session->set_flashdata('success', 'Product updated successfully');
            redirect('products');
        }
        $this->load->view('products/form', $data);
    }

    public function delete($id)
    {
        $this->Product_model->delete($id);
        $this->session->set_flashdata('success', 'Product deleted successfully');
        redirect('products');
    }
}
