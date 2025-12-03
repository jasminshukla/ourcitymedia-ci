<?php


class Loyalty_model extends CI_Model
{
    public function getLoyaltyRewardResultData()
	{
		$query = $this->db
        ->select('t1.*')
        ->from('user t1')
        ->where(['t1.fullname!='=>'','t1.is_suspended'=>0])
        ->get();
		return $query->result_array();
	}
}

?>