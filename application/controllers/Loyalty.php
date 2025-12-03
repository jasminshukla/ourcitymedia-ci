<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Loyalty extends CI_Controller {

	public function header_and_footer($page, $data)
    {
        $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar',$data);
        $this->load->view($page);
        $this->load->view('includes/footer');
    }

	public function index()
    {
        $data['title'] = 'Loyalty & Reward';
        $page = 'loyalty_reward/index';
        $this->header_and_footer($page, $data);
    }
	public function viewLoyaltyReward()
    {
		$data['list'] = $this->loyalty_model->getLoyaltyRewardResultData();
		$this->load->view('loyalty_reward/tb',$data);
    }
}
