<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Producto_model extends CI_Model {

    // Obtener todos los productos
    public function get_all() {
        $query = $this->db->get('productos');
        return $query->result_array();
    }

    // Insertar un producto
    public function insert($data) {
        return $this->db->insert('productos', $data);
    }

    // Obtener un producto por su ID (para editar)
    public function get_by_id($id) {
        $query = $this->db->get_where('productos', array('id' => $id));
        return $query->row_array();
    }

    // Actualizar un producto
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('productos', $data);
    }

    // Eliminar un producto
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('productos');
    }
}