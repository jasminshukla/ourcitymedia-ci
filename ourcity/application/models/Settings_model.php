<?php


class Settings_model extends CI_Model
{
    public function updateSettings($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/settings';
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

                $fileName = "settings/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('settings',[]);
                $cat_image = ltrim($cat_images['icon'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->update('settings', $data); 
	}
}

?>