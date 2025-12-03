<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Coupon extends CI_Controller {

    public function couponsByVendorId()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                if(isset($_REQUEST['vendor_id']) && $_REQUEST['vendor_id']!=='')
                {
                    $category_id = null;
                    if(isset($_REQUEST['category_id']) && $_REQUEST['category_id']!=='')
                    {
                        $category_id = $_REQUEST['category_id'];
                    }
                    $response = [];
                    $vendor_id = $_REQUEST['vendor_id'];
                    $list = $this->website_model->getCouponByVendorId($vendor_id,$category_id);
                    foreach($list as $key => $val)
                    {
                        $array = array(
                            'id' => $val['id'],
                            'vendor_id' => $val['vendor_id'],
                            'vendor_name' => $val['vendor_name'],
                            'vendor_mobile' => $val['contact_mobile'],
                            'vendor_address' => $val['vendor_address'],
                            'vendor_banner' => base_url('assets/uploads/'.$val['vendor_banner'].''),
                            'coupon_category_id' => $val['coupon_category_id'],
                            'category_name' => $val['category_name'],
                            'plan_id' => $val['plan_id'],
                            'coupon_code' => $val['coupon_code'],
                            'title' => $val['title'],
                            'description' => $val['description'],
                            'coupon_type' => $val['coupon_type'],
                            'actual_revenue' => $val['actual_revenue'],
                            'estimated_revenue' => $val['estimated_revenue'],
                            'off_percentage' => $val['off_percentage'],
                            'available_days' => $val['available_days'],
                            'off_percentage' => $val['off_percentage'],
                            'icon' =>base_url('assets/uploads/'.$val['icon'].''),
                            'created' => date('d-m-Y',strtotime($val['created'])),
                        );
                        if(isset($_REQUEST['user_id'])){
                            //redeem count
                            $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$_REQUEST['user_id'],'coupon_id'=>$val['id'],'is_redeem'=>1]);
                            $redeem_left = $val['redeem_limit'] - $countCouponRedeemed;
                            $array['redeem_limit'] = $redeem_left.' out of '.$val['redeem_limit'];
                        }     else{
                            $array['redeem_limit'] = $val['redeem_limit'];
                        }
                        array_push($response,$array);
                    }
                    echo json_encode(['return'=>true,'list'=>$response]);
                }
                else
                {
                    echo json_encode(['return'=>false,'msg'=>'`vendor_id` is required']);
                }
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
//     public function couponCategories()
//     {
//         if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
// 	    {
//     	    if($_REQUEST['api_key'] == get_setting()['api_key'])
//     	    {
//                 $response = [];
//                 $list = $this->model->getResultData('coupon_category',['is_disable'=>0]);
//         		foreach($list as $key => $val)
//         		{
//         			$array = array(
//         				'id' => $val['id'],
//         				'category_name' => $val['name'],
//         				'icon' =>base_url('assets/uploads/'.$val['icon'].''),
//         				'banner' =>base_url('assets/uploads/'.$val['banner'].''),
//         				'description' => $val['description'],
//         				'created' => date('d-m-Y',strtotime($val['created'])),
//         			);
					
//         			array_push($response,$array);
//         		}
//         		echo json_encode(['return'=>true,'list'=>$response]);
//     	    }
//     	    else
//     		{
//                 echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
//     		}
// 	    }
// 	    else
// 		{
//             echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
// 		}
//     }
    public function couponCategoryDetailById()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                if(isset($_REQUEST['category_id']) && $_REQUEST['category_id']!=='')
	            {
                    $response = [];
                    $val = $this->model->getRowData('coupon_category',['id'=>$_REQUEST['category_id']]);
                    $array = array(
                        'id' => $val['id'],
                        'category_name' => $val['name'],
                        'icon' =>base_url('assets/uploads/'.$val['icon'].''),
                        'banner' =>base_url('assets/uploads/'.$val['banner'].''),
                        'description' => $val['description'],
                        'created' => date('d-m-Y',strtotime($val['created'])),
                    );
                    
                    array_push($response,$array);
                    echo json_encode(['return'=>true,'list'=>$response]);
                }
                else
                {
                    echo json_encode(['return'=>false,'msg'=>'`category_id` is required']);
                }
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
    public function couponsByCategoryId()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                if(isset($_REQUEST['category_id']) && $_REQUEST['category_id']!=='')
                {
                    $response = [];
                    $coupon_type = '';
                    if(isset($_REQUEST['coupon_type']) && $_REQUEST['coupon_type']!==''){
                        $coupon_type = $_REQUEST['coupon_type'];
                    }
                    $list = $this->coupon_model->getCouponByCategoryId($_REQUEST['category_id'],$coupon_type);
                    foreach($list as $key => $val)
                    {
                        $array = array(
                            'coupon_id' => $val['id'],
                            'category_id' => $val['coupon_category_id'],
                            'category_name' => $val['category_name'],
                            'category_icon' =>base_url('assets/uploads/'.$val['category_icon'].''),
                            'category_banner' =>base_url('assets/uploads/'.$val['category_banner'].''),
                            'category_description' => $val['category_description'],
                            'coupon_title' => $val['title'],
                            'coupon_code' => $val['coupon_code'],
                            'coupon_icon' =>base_url('assets/uploads/'.$val['icon'].''),
                            'coupon_description' => $val['description'],
                            'coupon_type' => $val['coupon_type'],
                            'redeem_limit' => $val['redeem_limit'],
                            'created' => date('d-m-Y',strtotime($val['created'])),
                        );
                        
                        array_push($response,$array);
                    }
                    echo json_encode(['return'=>true,'list'=>$response]);
                }
                else
                {
                    echo json_encode(['return'=>false,'msg'=>'`category_id` is required']);
                }
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
    public function redeemCoupon(){
        if(isset($_POST['api_key']) && $_POST['api_key']!=='')
	    {
    	    if($_POST['api_key'] == get_setting()['api_key'])
    	    {
                if(isset($_POST['user_id']) && $_POST['user_id'] !== '')
                {
                    if(isset($_POST['coupon_id']) && $_POST['coupon_id'] !== ''){
                        $coupon = $this->model->getRowData('coupon',['id'=>$_POST['coupon_id']]);
                        //check user is subscribed or not for paid coupons
                        $userData = $this->model->getRowData('user',['id'=>$_POST['user_id']]);
                        // $is_expired = checkSubscriptionExpiration($userData['subscription_expired_on'],$userData['order_id']);
                        $is_expired = checkSubscriptionExpirationByVendor($_POST['user_id'],$coupon['vendor_id']);
                        if($coupon['coupon_type'] == 'Free' || $is_expired !== 'expired' && $is_expired !== '' ){ 
                            //check this coupon is accepted by vendor or not
                            // $isRedeemCoupon = $this->model->getRowData('coupon_redemption',['user_id'=>$_POST['user_id'],'coupon_id'=>$_POST['coupon_id']],null,'id','desc');
                            // if(empty($isRedeemCoupon) || $isRedeemCoupon['is_redeem'] == 1){
                                //check redeem limit is over or not
                                $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$_POST['user_id'],'coupon_id'=>$_POST['coupon_id'],'is_redeem'=>1]);
                                if($countCouponRedeemed >= $coupon['redeem_limit']){
                                    $redeemStatus = 'out';
                                }else{
                                    $redeemStatus = 'in';
                                }
                                if($redeemStatus == 'in'){
                                    $vendor_id = $this->model->getRowData('coupon',['id'=>$_POST['coupon_id']])['vendor_id'];
                                    // $redeem_code=mt_rand(1000, 9999);
                                    $array = array(
                                        'coupon_id' => $_POST['coupon_id'],
                                        'vendor_id' => $vendor_id,
                                        'user_id' =>  $_POST['user_id'],
                                        'is_redeem' => '1',
                                        // 'redeem_code' => $redeem_code,
                                    );
                                    if($this->model->add('coupon_redemption',$array)){
                                        echo json_encode(['return'=>true,'msg'=>'coupon redeemed']);
                                    }
                                }else{
                                    echo json_encode(['return'=>false,'msg'=>'Redeem limit is over']);
                                }
                            // }else{
                            //     echo json_encode(['return'=>false,'msg'=>'Coupon is pending to redeem by vendor. Redeem code - '.$isRedeemCoupon['redeem_code'].'']);
                            // }
                        }else{
                            echo json_encode(['return'=>false,'msg'=>'Your subscription is expired']);
                        }
                    
                    }else{
                        echo json_encode(['return'=>false,'msg'=>'coupon_id is required']);
                    }
                }
                else
                {
                    echo json_encode(['return'=>false,'msg'=>'user_id is required']);
                }
            }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
	}

    public function getFreeCoupons()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $list = $this->website_model->getFreeCoupons();
                foreach($list as $key => $val)
                {
                    $array = array(
                        'id' => $val['id'],
                        'vendor_id' => $val['vendor_id'],
                        'coupon_category_id' => $val['coupon_category_id'],
                        'category_name' => $val['category_name'],
                        'plan_id' => $val['plan_id'],
                        'coupon_code' => $val['coupon_code'],
                        'title' => $val['title'],
                        'description' => $val['description'],
                        'coupon_type' => $val['coupon_type'],
                        'actual_revenue' => $val['actual_revenue'],
                        'estimated_revenue' => $val['estimated_revenue'],
                        'off_percentage' => $val['off_percentage'],
                        'available_days' => $val['available_days'],
                        'off_percentage' => $val['off_percentage'],
                        'icon' =>base_url('assets/uploads/'.$val['icon'].''),
                        'created' => date('d-m-Y',strtotime($val['created'])),
                    );
                    if(isset($_REQUEST['user_id'])){
                        //redeem count
                        $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$_REQUEST['user_id'],'coupon_id'=>$val['id'],'is_redeem'=>1]);
                        $redeem_left = $val['redeem_limit'] - $countCouponRedeemed;
                        $array['redeem_limit'] = $redeem_left.' out of '.$val['redeem_limit'];
                    }     else{
                        $array['redeem_limit'] = $val['redeem_limit'];
                    }
                    array_push($response,$array);
                }
                echo json_encode(['return'=>true,'list'=>$response]);
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
    public function getTodaySpecialCoupons()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $list = $this->website_model->getTodaySpecialResultData();
                foreach($list as $key => $val)
                {
                    $array = array(
                        'id' => $val['id'],
                        'vendor_id' => $val['vendor_id'],
                        'coupon_category_id' => $val['coupon_category_id'],
                        'category_name' => $val['category_name'],
                        'plan_id' => $val['plan_id'],
                        'coupon_code' => $val['coupon_code'],
                        'title' => $val['title'],
                        'description' => $val['description'],
                        'coupon_type' => $val['coupon_type'],
                        'actual_revenue' => $val['actual_revenue'],
                        'estimated_revenue' => $val['estimated_revenue'],
                        'off_percentage' => $val['off_percentage'],
                        'available_days' => $val['available_days'],
                        'off_percentage' => $val['off_percentage'],
                        'priority' => $val['priority'],
                        'icon' =>base_url('assets/uploads/'.$val['icon'].''),
                        'created' => date('d-m-Y',strtotime($val['created'])),
                    );
                    if(isset($_REQUEST['user_id'])){
                        //redeem count
                        $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$_REQUEST['user_id'],'coupon_id'=>$val['id'],'is_redeem'=>1]);
                        $redeem_left = $val['redeem_limit'] - $countCouponRedeemed;
                        $array['redeem_limit'] = $redeem_left.' out of '.$val['redeem_limit'];
                    }     else{
                        $array['redeem_limit'] = $val['redeem_limit'];
                    }
                    array_push($response,$array);
                }
                echo json_encode(['return'=>true,'list'=>$response]);
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
    public function getBestSellerCoupons()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $list = $this->website_model->getBestSellerResultData();
                foreach($list as $key => $val)
                {
                    $array = array(
                        'id' => $val['id'],
                        'vendor_id' => $val['vendor_id'],
                        'coupon_category_id' => $val['coupon_category_id'],
                        'category_name' => $val['category_name'],
                        'plan_id' => $val['plan_id'],
                        'coupon_code' => $val['coupon_code'],
                        'title' => $val['title'],
                        'description' => $val['description'],
                        'coupon_type' => $val['coupon_type'],
                        'actual_revenue' => $val['actual_revenue'],
                        'estimated_revenue' => $val['estimated_revenue'],
                        'off_percentage' => $val['off_percentage'],
                        'available_days' => $val['available_days'],
                        'off_percentage' => $val['off_percentage'],
                        'priority' => $val['priority'],
                        'icon' =>base_url('assets/uploads/'.$val['icon'].''),
                        'created' => date('d-m-Y',strtotime($val['created'])),
                    );
                    if(isset($_REQUEST['user_id'])){
                        //redeem count
                        $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$_REQUEST['user_id'],'coupon_id'=>$val['id'],'is_redeem'=>1]);
                        $redeem_left = $val['redeem_limit'] - $countCouponRedeemed;
                        $array['redeem_limit'] = $redeem_left.' out of '.$val['redeem_limit'];
                    }     else{
                        $array['redeem_limit'] = $val['redeem_limit'];
                    }
                    array_push($response,$array);
                }
                echo json_encode(['return'=>true,'list'=>$response]);
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
    public function couponCategories()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                if(isset($_REQUEST['vendor_id']) && $_REQUEST['vendor_id']!=='')
    	        {
                    $response = [];
                    $category_id_array = array();
                    $list = $this->model->getResultData('coupon',['is_disable'=>0,'vendor_id'=>$_REQUEST['vendor_id']]);
                    foreach($list as $key => $val)
                    {
                        if(!in_array($val['coupon_category_id'],$category_id_array)){
                            array_push($category_id_array,$val['coupon_category_id']);
                        }
                       
                    }
                    
                    if(!empty($category_id_array)){
                        foreach($category_id_array as $category_id)
                        {
                            $val = $this->model->getRowData('coupon_category',['id'=>$category_id]);
                            $array = array(
                                'id' => $val['id'],
                                'category_name' => $val['name'],
                                'icon' =>base_url('assets/uploads/'.$val['icon'].''),
                                'banner' =>base_url('assets/uploads/'.$val['banner'].''),
                                'description' => $val['description'],
                                'created' => date('d-m-Y',strtotime($val['created'])),
                            );
                            
                            array_push($response,$array);
                        }
                        echo json_encode(['return'=>true,'list'=>$response]);
                    }else{
                        echo json_encode(['return'=>false,'msg'=>'no category found']);
                    }
                    
                }
                else{
                    echo json_encode(['return'=>false,'msg'=>'vendor_id is required']);
                }
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }

    
}
