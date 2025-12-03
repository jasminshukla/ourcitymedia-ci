<?php


class Model extends CI_Model
{
	public function add($table, $data)
	{
		return $this->db->insert($table, $data);
	}
	public function edit($tb,$data,$cond) 
	{
		return $this->db->where($cond)->update($tb,$data);
	}
	public function deleteData($tb,$cond)
	{
	 	return $this->db->where($cond)->delete($tb);
	}
	public function getRowData($table,$cond)
	{
		return $this->db->get_where($table, $cond)->row_array();
	}
	public function getResultData($tb,$cond,$limit=null)
	{
		return $this->db->limit($limit)->get_where($tb, $cond)->result_array();
	}
	public function countData($table,$cond)
	{
		return $this->db->get_where($table, $cond)->num_rows();
	}
		public function check_mobile($table,$cond)
	{
		return $this->db->get_where($table, $cond)->result_array();
	}
}

?>