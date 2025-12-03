<?php


class Staff_model extends CI_Model
{
	public function getStaff()
	{
	 $query = $this->db->get('staff');
            return $query->result_array();
	}
}

?>