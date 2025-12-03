<?php


class User_model extends CI_Model
{
    public function getUserRowData($id)
	{
        $query = $this->db
        ->select('t1.*,t2.name as country_name,t3.name as state_name,t4.name as city_name')
        ->from('user t1')
        ->join('countries t2', 't2.id = t1.country','left') 
        ->join('states t3', 't3.id = t1.state','left') 
        ->join('cities t4', 't4.id = t1.city','left') 
        ->where(['t1.id'=>$id])
        ->get();
		return $query->row_array();
	}
	public function addUser($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/user';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['pic']['name'])) {
            //upload images
            $_FILES['pics']['name'] = $_FILES['pic']['name'];
            $_FILES['pics']['type'] = $_FILES['pic']['type'];
            $_FILES['pics']['tmp_name'] = $_FILES['pic']['tmp_name'];
            $_FILES['pics']['size'] = $_FILES['pic']['size'];
            $_FILES['pics']['error'] = $_FILES['pic']['error'];

            if ($this->upload->do_upload('pics')) {
                $image_data = $this->upload->data();

                $fileName = "user/" . $image_data['file_name'];
            }
            $data['profile_pic'] = $fileName;
        } else {
            $data['profile_pic'] = "";
        }
         return $this->db->insert('user', $data);
	}
    public function updateUser($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/user';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['pic']['name'])) {
            //upload images
            $_FILES['pics']['name'] = $_FILES['pic']['name'];
            $_FILES['pics']['type'] = $_FILES['pic']['type'];
            $_FILES['pics']['tmp_name'] = $_FILES['pic']['tmp_name'];
            $_FILES['pics']['size'] = $_FILES['pic']['size'];
            $_FILES['pics']['error'] = $_FILES['pic']['error'];

            if ($this->upload->do_upload('pics')) {
                $image_data = $this->upload->data();

                $fileName = "user/" . $image_data['file_name'];
            }
            $data['profile_pic'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('user',['id'=>$id]);
                $cat_image = ltrim($cat_images['profile_pic'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('user', $data); 
	}
    public function deleteUser($id)
    {
        $cat_images = $this->model->getRowData('user',['id'=>$id]);
        $cat_image = ltrim($cat_images['profile_pic'], '/');
        if(is_file('./assets/uploads/'.$cat_image))
        {
            unlink('./assets/uploads/'.$cat_image);
        }
		return $this->db->where('id', $id)->delete('user');
	}
  
}

?>