<?php


class Coupon_model extends CI_Model
{
    public function getCouponVendorRowData($id)
	{
        $query = $this->db
        ->select('t1.*,t2.name as country_name,t3.name as state_name,t4.name as city_name')
        ->from('coupon_vendor t1')
        ->join('countries t2', 't2.id = t1.country') 
        ->join('states t3', 't3.id = t1.state') 
        ->join('cities t4', 't4.id = t1.city') 
        ->where(['t1.id'=>$id])
        ->get();
		return $query->row_array();
	}
	public function addCoupon($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/coupon';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['banner']['name'])) {
            //upload images
            $_FILES['banners']['name'] = $_FILES['banner']['name'];
            $_FILES['banners']['type'] = $_FILES['banner']['type'];
            $_FILES['banners']['tmp_name'] = $_FILES['banner']['tmp_name'];
            $_FILES['banners']['size'] = $_FILES['banner']['size'];
            $_FILES['banners']['error'] = $_FILES['banner']['error'];

            if ($this->upload->do_upload('banners')) {
                $image_data = $this->upload->data();

                $fileName = "coupon/" . $image_data['file_name'];
            }
            $data['banner'] = $fileName;
        } else {
            $data['banner'] = "";
        }
        if (!empty($fileName))
        {  
            return $this->db->insert('coupon', $data);
        }
	}
    public function updateCoupon($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/coupon';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['banner']['name'])) {
            //upload images
            $_FILES['banners']['name'] = $_FILES['banner']['name'];
            $_FILES['banners']['type'] = $_FILES['banner']['type'];
            $_FILES['banners']['tmp_name'] = $_FILES['banner']['tmp_name'];
            $_FILES['banners']['size'] = $_FILES['banner']['size'];
            $_FILES['banners']['error'] = $_FILES['banner']['error'];

            if ($this->upload->do_upload('banners')) {
                $image_data = $this->upload->data();

                $fileName = "coupon/" . $image_data['file_name'];
            }
            $data['banner'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('coupon',['id'=>$id]);
                $cat_image = ltrim($cat_images['banner'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('coupon', $data); 
	}
    public function getCouponResultData($where=null)
	{
		$this->db
        ->select('t1.*,t2.name as vendor_name,t2.email as vendor_email,t2.id as coupon_vendor_id')
        ->from('coupon t1')
        ->join('coupon_vendor t2', 't2.id = t1.vendor_id');
        if($where!== null)
        {
            $this->db->where($where);
        } 
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getCouponRowData($id)
	{
		$query = $this->db
        ->select('t1.*,t2.name as vendor_name,t2.email as vendor_email,t2.id as coupon_vendor_id')
        ->from('coupon t1')
        ->join('coupon_vendor t2', 't2.id = t1.vendor_id')  
        ->where('t1.id',$id)
        ->get();
		return $query->row_array();
	}
}

?>