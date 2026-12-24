<?php
class Payment_model extends CI_Model {

    protected $table = 'payments';

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function updateByOrder($orderId, $data) {
        return $this->db->where('order_id', $orderId)->update($this->table, $data);
    }

    public function getByOrder($orderId) {
        return $this->db->where('order_id', $orderId)->get($this->table)->row_array();
    }
}
