<?php


class Advertisement_model extends CI_Model
{
    public function addAdvertisement($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/advertisement';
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
                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/advertisement/'. $image_data['file_name'],
                    // 'width' => 700,
                    // 'height' => 500,
                    'width' => 700,
                    'height' => 200,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/advertisement/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "advertisement/" . $image_data['file_name'];
            }
            $data['banner'] = $fileName;
        } else {
            $data['banner'] = "";
        }
        if (!empty($fileName))
        {  
            // return $this->db->insert('news', $data);
        }
         return $this->db->insert('advertisement', $data);
	}
	// public function addAdvertisement($data)
	// {
	// 	$config['file_name'] = rand(10000, 10000000000);
    //     $config['upload_path'] = './assets/uploads/advertisement';
    //     $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
    //     $this->load->library('upload', $config);
    //     $this->upload->initialize($config);

    //     if (!empty($_FILES['banner']['name'])) {
    //         //upload images
    //         $_FILES['banners']['name'] = $_FILES['banner']['name'];
    //         $_FILES['banners']['type'] = $_FILES['banner']['type'];
    //         $_FILES['banners']['tmp_name'] = $_FILES['banner']['tmp_name'];
    //         $_FILES['banners']['size'] = $_FILES['banner']['size'];
    //         $_FILES['banners']['error'] = $_FILES['banner']['error'];

    //         if ($this->upload->do_upload('banners')) {
    //             $image_data = $this->upload->data();

    //             $fileName = "advertisement/" . $image_data['file_name'];
    //         }
    //         $data['banner'] = $fileName;
    //     } else {
    //         $data['banner'] = "";
    //     }
    //     if (!empty($fileName))
    //     {  
    //         return $this->db->insert('advertisement', $data);
    //     }
	// }
    public function updateAdvertisement($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/advertisement';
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
                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/advertisement/'. $image_data['file_name'],
                    // 'width' => 700,
                    // 'height' => 500,
                    'width' => 700,
                    'height' => 200,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/advertisement/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "advertisement/" . $image_data['file_name'];
            }
            $data['banner'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('advertisement',['id'=>$id]);
                $cat_image = ltrim($cat_images['banner'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('advertisement', $data); 
	}
    // public function updateAdvertisement($data,$id)
	// {
	// 	$config['file_name'] = rand(10000, 10000000000);
    //     $config['upload_path'] = './assets/uploads/advertisement';
    //     $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
    //     $this->load->library('upload', $config);
    //     $this->upload->initialize($config);

    //     if (!empty($_FILES['banner']['name'])) {
    //         //upload images
    //         $_FILES['banners']['name'] = $_FILES['banner']['name'];
    //         $_FILES['banners']['type'] = $_FILES['banner']['type'];
    //         $_FILES['banners']['tmp_name'] = $_FILES['banner']['tmp_name'];
    //         $_FILES['banners']['size'] = $_FILES['banner']['size'];
    //         $_FILES['banners']['error'] = $_FILES['banner']['error'];

    //         if ($this->upload->do_upload('banners')) {
    //             $image_data = $this->upload->data();

    //             $fileName = "advertisement/" . $image_data['file_name'];
    //         }
    //         $data['banner'] = $fileName;
    //         if (!empty($fileName))    
    //         {
    //             $cat_images = $this->model->getRowData('advertisement',['id'=>$id]);
    //             $cat_image = ltrim($cat_images['banner'], '/');
    //             if(is_file('./assets/uploads/'.$cat_image))
    //             {
    //                 unlink('./assets/uploads/'.$cat_image);
    //             }
    //         }
    //     } 
    //     return $this->db->where('id', $id)->update('advertisement', $data); 
	// }
    public function deleteAdvertisement($id)
    {
        $cat_images = $this->model->getRowData('advertisement',['id'=>$id]);
        $cat_image = ltrim($cat_images['banner'], '/');
        if(is_file('./assets/uploads/'.$cat_image))
        {
            unlink('./assets/uploads/'.$cat_image);
        }
		return $this->db->where('id', $id)->delete('advertisement');
	}
    public function getAdvertisementResultData()
	{
		$query = $this->db
        ->select('t1.*,t2.slot_name,t2.id as slot_id,t3.name as advertiser_name,t3.id as advertiser_id')
        ->from('advertisement t1')
        ->join('advertisement_slot t2', 't2.id = t1.slot_id')  
        ->join('advertiser t3', 't3.id = t1.advertiser_id')  
        ->get();
		return $query->result_array();
	}
    public function getAdvertisementRowData($id)
	{
		$query = $this->db
        ->select('t1.*,t2.slot_name,t2.id as slot_id,t3.name as advertiser_name,t3.id as advertiser_id')
        ->from('advertisement t1')
        ->join('advertisement_slot t2', 't2.id = t1.slot_id')  
        ->join('advertiser t3', 't3.id = t1.advertiser_id')   
        ->where('t1.id',$id)
        ->get();
		return $query->row_array();
	}
}

?>