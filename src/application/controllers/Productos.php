<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Productos extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cargamos el modelo en el constructor para que esté disponible en todo el archivo
        $this->load->model('Producto_model');
    }

    // Listar productos
    public function index() {
        $data['productos'] = $this->Producto_model->get_all();
        $this->load->view('productos/index', $data);
    }

    // Pantalla de Crear y procesar el guardado
    public function crear() {
        // Si viene por POST, procesamos el formulario
        if ($this->input->post()) {
            $data = array(
                'nombre' => $this->input->post('nombre'),
                'precio' => $this->input->post('precio'),
                'stock'  => $this->input->post('stock')
            );
            $this->Producto_model->insert($data);
            redirect('productos');
        }
        
        // Si no, solo mostramos la vista del formulario
        $this->load->view('productos/crear');
    }

    // Pantalla de Editar y procesar la actualización
    public function editar($id) {
        if ($this->input->post()) {
            $data = array(
                'nombre' => $this->input->post('nombre'),
                'precio' => $this->input->post('precio'),
                'stock'  => $this->input->post('stock')
            );
            $this->Producto_model->update($id, $data);
            redirect('productos');
        }

        $data['producto'] = $this->Producto_model->get_by_id($id);
        $this->load->view('productos/editar', $data);
    }

    // Eliminar registro
    public function eliminar($id) {
        $this->Producto_model->delete($id);
        redirect('productos');
    }
}