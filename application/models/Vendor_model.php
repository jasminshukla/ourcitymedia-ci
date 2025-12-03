<?php


class Vendor_model extends CI_Model
{
    public function getVendorBranchRowData($id)
	{
        $query = $this->db
        ->select('t1.*,t2.name as country_name,t3.name as state_name,t4.name as city_name,t5.name as vendor_name')
        ->from('vendor_branch t1')
        ->join('countries t2', 't2.id = t1.country') 
        ->join('states t3', 't3.id = t1.state') 
        ->join('cities t4', 't4.id = t1.city') 
        ->join('vendor t5', 't5.id = t1.vendor_id') 
        ->where(['t1.id'=>$id])
        ->get();
		return $query->row_array();
	}
	public function getVendorBranchResultData($where = null)
	{
		$this->db
        ->select('t1.*,t2.name as country_name,t3.name as state_name,t4.name as city_name,t5.name as vendor_name')
        ->from('vendor_branch t1')
        ->join('countries t2', 't2.id = t1.country') 
        ->join('states t3', 't3.id = t1.state') 
        ->join('cities t4', 't4.id = t1.city') 
        ->join('vendor t5', 't5.id = t1.vendor_id') ;
        if($where !== null)
        {
            $this->db->where($where);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getVendorCouponResultData($where=null,$vendor=null,$type=null,$status=null)
	{
		$this->db
        ->select('t1.*,t2.name as vendor_name,t3.name as vendor_branch_name,t4.name as category_name,t5.name as plan_name')
        ->from('coupon t1')
        ->join('vendor t2', 't2.id = t1.vendor_id','left') 
        ->join('vendor_branch t3', 't3.id = t1.vendor_branch_id','left') 
        ->join('coupon_category t4', 't4.id = t1.coupon_category_id','left')
        ->join('subscription_plans t5', 't5.id = t1.plan_id','left');
        if($where !== null){
            $this->db->where($where);
        }
        if($vendor !== null){
            $this->db->where('t1.vendor_id',$vendor);
        }
        if($type !== null){
            $this->db->where('t1.coupon_type',$type);
        }
        if($status !== null){
            $this->db->where('t1.is_approve',$status);
        }
        $this->db->order_by('t1.id','DESC');
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getVendorCouponRowData($id)
	{
		$query = $this->db
        ->select('t1.*,t2.name as vendor_name,t3.name as vendor_branch_name,t4.name as category_name,t5.name as plan_name')
        ->from('coupon t1')
        ->join('vendor t2', 't2.id = t1.vendor_id','left') 
        ->join('vendor_branch t3', 't3.id = t1.vendor_branch_id','left') 
        ->join('coupon_category t4', 't4.id = t1.coupon_category_id','left')   
        ->join('subscription_plans t5', 't5.id = t1.plan_id','left')
        ->where(['t1.id'=>$id])
        ->get();
		return $query->row_array();
	}
    public function addVendor($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/vendor';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['icon']['name'])) {
            //upload images
            $_FILES['icons']['name'] = $_FILES['icon']['name'];
            $_FILES['icons']['type'] = $_FILES['icon']['type'];
            $_FILES['icons']['tmp_name'] = $_FILES['icon']['tmp_name'];
            $_FILES['icons']['size'] = $_FILES['icon']['size'];
            $_FILES['icons']['error'] = $_FILES['icon']['error'];

            if ($this->upload->do_upload('icons')) {
                $image_data = $this->upload->data();

                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/vendor/'. $image_data['file_name'],
                    'width' => 435,
                    'height' => 300,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/vendor/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();

                $fileName = "vendor/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
        } else {
            $data['icon'] = "";
        }
        //Banner upload
        if (!empty($_FILES['banner']['name'])) {
            //upload images
            $_FILES['banners']['name'] = $_FILES['banner']['name'];
            $_FILES['banners']['type'] = $_FILES['banner']['type'];
            $_FILES['banners']['tmp_name'] = $_FILES['banner']['tmp_name'];
            $_FILES['banners']['size'] = $_FILES['banner']['size'];
            $_FILES['banners']['error'] = $_FILES['banner']['error'];

            if ($this->upload->do_upload('banners')) {
                $banner_data = $this->upload->data();

                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/vendor/'. $banner_data['file_name'],
                    'width' => 1920,
                    'height' => 500,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/vendor/'. $banner_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();

                $fileName2 = "vendor/" . $banner_data['file_name'];
            }
            $data['banner'] = $fileName2;
        } else {
            $data['banner'] = "";
        }

        // if (!empty($fileName))
        // {  
            return $this->db->insert('vendor', $data);
        // }
	}
    public function updateVendor($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/vendor';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['icon']['name'])) {
            //upload images
            $_FILES['icons']['name'] = $_FILES['icon']['name'];
            $_FILES['icons']['type'] = $_FILES['icon']['type'];
            $_FILES['icons']['tmp_name'] = $_FILES['icon']['tmp_name'];
            $_FILES['icons']['size'] = $_FILES['icon']['size'];
            $_FILES['icons']['error'] = $_FILES['icon']['error'];

            if ($this->upload->do_upload('icons')) {
                $image_data = $this->upload->data();

                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/vendor/'. $image_data['file_name'],
                    'width' => 435,
                    'height' => 300,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/vendor/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();

                $fileName = "vendor/" . $image_data['file_name'];
            }
            // print_r($this->upload->display_errors());die();
            $data['icon'] = $fileName;
            if (!empty($fileName))    
            {
                $images = $this->model->getRowData('vendor',['id'=>$id]);
                if($images['icon'] !== '' && $images['icon'] !== NULL){
                    $image = ltrim($images['icon'], '/');
                    if(is_file('./assets/uploads/'.$image))
                    {
                        unlink('./assets/uploads/'.$image);
                    }
                }
                
            }
        } 
        //banner upload
        if (!empty($_FILES['banner']['name'])) {
            //upload images
            $_FILES['banners']['name'] = $_FILES['banner']['name'];
            $_FILES['banners']['type'] = $_FILES['banner']['type'];
            $_FILES['banners']['tmp_name'] = $_FILES['banner']['tmp_name'];
            $_FILES['banners']['size'] = $_FILES['banner']['size'];
            $_FILES['banners']['error'] = $_FILES['banner']['error'];

            if ($this->upload->do_upload('banners')) {
                $banner_data = $this->upload->data();
                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/vendor/'. $banner_data['file_name'],
                    'width' => 1920,
                    'height' => 500,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/vendor/'. $banner_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();

                $fileName2 = "vendor/" . $banner_data['file_name'];
            }
            // print_r($this->upload->display_errors());die();
            $data['banner'] = $fileName2;
            if (!empty($fileName2))    
            {
                $banner_images = $this->model->getRowData('vendor',['id'=>$id]);
                if($banner_images['banner'] !== '' && $banner_images['banner'] !== NULL){
                    $banner_image = ltrim($banner_images['banner'], '/');
                    if(is_file('./assets/uploads/'.$banner_image))
                    {
                        unlink('./assets/uploads/'.$banner_image);
                    }
                }
            }
        } 
        return $this->db->where('id', $id)->update('vendor', $data); 
	}
	public function getVendorRowData($id)
	{
        $query = $this->db
        ->select('t1.*,t2.name as country_name,t3.name as state_name,t4.name as city_name')
        ->from('vendor t1')
        ->join('countries t2', 't2.id = t1.country','left') 
        ->join('states t3', 't3.id = t1.state','left') 
        ->join('cities t4', 't4.id = t1.city','left') 
        ->where(['t1.id'=>$id])
        ->get();
		return $query->row_array();
	}
   
}

?>