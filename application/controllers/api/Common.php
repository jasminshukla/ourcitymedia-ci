<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common extends CI_Controller {

	public function languages()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
        		$list = $this->model->getResultData('news_language',['is_disable' => 0]);
        		foreach($list as $key => $val)
        		{
        			$array = array(
        				'id' => $val['id'],
        				'name' => $val['name'],
        				'shortname' => $val['shortname'],
        				'icon' => base_url('assets/uploads/'.$val['icon'].''),
        			);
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
	public function cities()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
        		$list = $this->model->getResultData('news_city',['is_disable' => 0]);
        		foreach($list as $key => $val)
        		{
        			$array = array(
        				'id' => $val['id'],
        				'name' => $val['name'],
        				'description' => $val['description'],
        				'icon' => base_url('assets/uploads/'.$val['icon'].''),
        				'facebook_url	' => $val['facebook_url'],
        				'insta_url' => $val['insta_url'],
        				'created' => $val['created'],
        			);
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
	public function newsCategories()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $list = $this->model->getResultData('news_category',['is_disable' => 0]);
        		foreach($list as $key => $val)
        		{
        			$array = array(
        				'id' => $val['id'],
        				'name' => $val['name'],
        				'icon' => $val['icon'],
        				'created' => $val['created'],
        			);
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
	public function eventCategories()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $list = $this->model->getResultData('event_category',['is_disable' => 0]);
        		foreach($list as $key => $val)
        		{
        			$array = array(
        				'id' => $val['id'],
        				'name' => $val['name'],
        				'icon' => $val['icon'],
        				'created' => $val['created'],
        			);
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
	public function userInfo()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_REQUEST['user_id']))
        		{
        			$data = $this->user_model->getUserRowData($_REQUEST['user_id']);
					$data['profile_pic'] = base_url('assets/uploads/'.$data['profile_pic']);
					$data['membership_id'] = $data['package_id'];
					if(checkSubscriptionExpiration($data['package_expired_on']) == 'active')
					{
						$data['membership_status'] = 'active';
						$data['membership_expired_on'] = date('d-m-Y',strtotime($data['package_expired_on']));
					}
					else
					{
						$data['membership_status'] = 'expired';
					}
        			if(!empty($data))
        			{
        				echo json_encode(['return'=>true,'list'=>$data]);
        			}
        			else
        			{
        				echo json_encode(['return'=>false,'msg'=>'No data found']);
        			}
        		}
        		else
        		{
        			echo json_encode(['return'=>false,'msg'=>'`user_id` is required']);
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
	public function advertisements()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $data = $this->website_model->getDetailAdvertisementRowData();
    			$array = array(
    				'id' => $data['id'],
    				'link' => $data['link'],
    				'banner' => base_url('assets/uploads/'.$data['banner']),
    				'created' => $data['created'],
    			);
    			array_push($response,$array);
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
	public function news_advertisements()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $data = $this->website_model->getNewsAdvertisementRowData();
    			$array = array(
    				'id' => $data['id'],
    				'link' => $data['link'],
    				'banner' => base_url('assets/uploads/'.$data['banner']),
    				'created' => $data['created'],
    			);
    			array_push($response,$array);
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
	public function membership()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $list = $this->model->getResultData('membership',['is_disable'=>0]);
        		foreach($list as $key => $val)
        		{
        			$array = array(
        				'id' => $val['id'],
        				'package_name' => $val['package_name'],
        				'package_price' => $val['package_price'],
        				'duration' => $val['duration'],
        				'package_description' => $val['package_description'],
        				'created' => $val['created'],
        			);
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
	public function appInfo()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_REQUEST['city_id']))
        		{
        			$data = $this->model->getRowData('news_city',['id'=>$_REQUEST['city_id']]);
        			$facebook_url = $data['facebook_url'];
        			$insta_url = $data['insta_url'];
        		}
        		else
        		{
        			$data = $this->model->getRowData('settings',[]);
        			$facebook_url = '';
        			$insta_url = '';
        		}
        		$response = array(
        			'icon' => base_url('assets/uploads/'.$data['icon'].''),
        			'phone1' => $data['phone1'],
        			'phone2' => $data['phone2'],
        			'email1' => $data['email1'],
        			'email2' => $data['email2'],
        			'address' => $data['address'],
        			'facebook_url' => $facebook_url,
        			'insta_url' => $insta_url,
        			'term_page_url' => base_url('terms-conditions'),
        			'policy_page_url' => base_url('privacy-policy'),
        		);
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
	public function updateProfile()
	{
	    if(isset($_POST['api_key']) && $_POST['api_key']!=='')
	    {
    	    if($_POST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_POST['id']))
        		{
        			if(isset($_POST['fullname'])){$array['fullname'] = $_POST['fullname'];}
        			if(isset($_POST['emailid'])){$array['emailid'] = $_POST['emailid'];}
        			if(isset($_POST['mobile'])){$array['mobile'] = $_POST['mobile'];}
        			if(isset($_POST['address'])){$array['address'] = $_POST['address'];}
        			if(isset($_POST['country'])){$array['country'] = $_POST['country'];}
        			if(isset($_POST['state'])){$array['state'] = $_POST['state'];}
        			if(isset($_POST['city'])){$array['city'] = $_POST['city'];}
        			if(isset($_POST['pincode'])){$array['pincode'] = $_POST['pincode'];}
        			if(!empty($array))
        			{
        				$this->user_model->updateUser($array,$_POST['id']);
        			}
        			echo json_encode(['return'=>true,'msg'=>'You details are updated successfully..']);
        		}
        		else
        		{
        			echo json_encode(['return'=>false,'msg'=>'`id` is required']);	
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
	public function getCountries()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $list = $this->model->getResultData('countries',[]);
        		foreach($list as $key => $val)
        		{
        			$array = array(
        				'id' => $val['id'],
        				'shortname' => $val['shortname'],
        				'name' => $val['name'],
        				'phonecode' => $val['phonecode'],
        			);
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
	public function getStatesByCountryId()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_REQUEST['country_id']))
        		{
        			$response = [];
        			$list = $this->model->getResultData('states',['country_id'=>$_REQUEST['country_id']]);
        			foreach($list as $key => $val)
        			{
        				$array = array(
        					'id' => $val['id'],
        					'name' => $val['name'],
        					'country_id' => $val['country_id'],
        				);
        				array_push($response,$array);
        			}
        			echo json_encode(['return'=>true,'list'=>$response]);
        		}
        		else
        		{
        			echo json_encode(['return'=>false,'msg'=>'`country_id` is required']);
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
	    
	public function getCitiesByStateId()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_REQUEST['state_id']))
        		{
        			$response = [];
        			$list = $this->model->getResultData('cities',['state_id'=>$_REQUEST['state_id']]);
        			foreach($list as $key => $val)
        			{
        				$array = array(
        					'id' => $val['id'],
        					'name' => $val['name'],
        					'state_id' => $val['state_id'],
        				);
        				array_push($response,$array);
        			}
        			echo json_encode(['return'=>true,'list'=>$response]);
        		}
        		else
        		{
        			echo json_encode(['return'=>false,'msg'=>'`state_id` is required']);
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
	public function getCountryCodes()
    {
        $response = [];
		foreach(getCountryWithPhoneCode() as $key => $val)
		{
			$array = array(
				'country_shortname' => $val['code'],
				'country' => $val['name'].' (+'.$val['phone'].')',
				'code_value' => $val['phone'],
			);
			array_push($response,$array);
		}
		echo json_encode(['return'=>true,'list'=>$response]);
    }
	public function getCoupons()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $list = $this->coupon_model->getCouponResultData(['t1.is_suspended'=>0]);
        		foreach($list as $key => $val)
        		{
        			$array = array(
        				'id' => $val['id'],
        				'vendor_name' => $val['vendor_name'],
        				'coupon_code' => $val['coupon_code'],
        				'banner' => base_url('assets/uploads/'.$val['banner'].''),
        				'startdate' => $val['startdate'],
        				'enddate' => $val['enddate'],
        				'created' => $val['created'],
        			);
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
    public function getToken()
    {
        $this->load->view('website/get_token');
    }
    public function testPushNotification()
    {
        if(isset($_POST['topic']) && isset($_POST['title']) && isset($_POST['message']) && isset($_POST['type']) && isset($_POST['id'])){
            $url ="https://fcm.googleapis.com/fcm/send";
            if($_POST['type']=='news'){
                $fields=array(
                    "to"=>'/topics/test_mohit',
                    "notification"=>array(
                        "body"=>$_POST['message'],
                        "title"=>$_POST['title'],
                        "icon"=>$_POST['icon'],
    				),
    				"data"=>array(
                        "news_id"=>$_POST['id'],
                        "type"=>$_POST['type'],
    				),
                );
    		}else{
    		    $fields=array(
                    "to"=>'/topics/test_mohit',
                    "notification"=>array(
                        "body"=>$_POST['message'],
                        "title"=>$_POST['title'],
                        "icon"=>$_POST['icon'],
    				),
    				"data"=>array(
                        "event_id"=>$_POST['id'],
                        "type"=>$_POST['type'],
    				),
                );
    		}
        
            $headers=array(
                'Authorization: key=AAAAwBPqeXo:APA91bGdiWDidisGqCT42StFL-sIFd4vNc_98A9BhcfVbIoB6sF80nKCPZNWtRlcXwXzsY41K0o-291gzwCOO03suERpMb4BJjKddVogQqF5LT7lC2FKGB2sJvSFJUOkcTJ1x0PweoMI',
                'Content-Type:application/json'
            );
        
            $ch=curl_init();
            curl_setopt($ch,CURLOPT_URL,$url);
            curl_setopt($ch,CURLOPT_POST,true);
            curl_setopt($ch,CURLOPT_HTTPHEADER,$headers);
            curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
            curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($fields));
            $result=curl_exec($ch);
            echo json_encode(['message'=>'Notification sent successfully']);
            // print_r($result);
    		curl_close($ch);
        }
        else{
            echo json_encode(['msg'=>'`title`,`topic`,`message`,`type`,`id` required']);
        }
    }
	public function upgradeMembership()
	{
		if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
				if(isset($_POST['membership_id']) && $_POST['membership_id'] !=='' && isset($_POST['user_id']) && $_POST['user_id'] !=='')
				{
					$membershipDetail = $this->model->getRowData('membership',['id'=>$_POST['membership_id']]);
					$userDetail = $this->model->getRowData('user',['id'=>$_POST['user_id']]);
					$duration = $membershipDetail['duration'];
					if(checkSubscriptionExpiration($userDetail['package_expired_on']) == 'expired' ||  $userDetail['package_expired_on'] == '' || $userDetail['package_expired_on'] == NULL)
					{
						$expiryDate = date('Y-m-d', strtotime('+'.$duration.''));
					}
					else
					{             
						$expiryDate = date('Y-m-d', strtotime("+".$duration."", strtotime($userDetail['package_expired_on']))); 
					}
					$array = array(
						'package_id' => $_POST['membership_id'],
						'package_expired_on' => $expiryDate,
					);
					if($this->model->edit('user',$array,['id'=>$_POST['user_id']]))
					{
						echo json_encode(['return'=>true,'msg'=>'Membership upgraded successfully..']);
					}
					else
					{
						echo json_encode(['return'=>false,'msg'=>'Something went wrong']);
					}
					
				}
				else
				{
					echo json_encode(['return'=>false,'msg'=>'`membership_id`,`user_id` is required']);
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
	public function booleanValueReturn()
	{
		if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
				if(isset($_REQUEST['user_id']) && $_REQUEST['user_id'] !=='')
				{
					$userDetail = $this->model->getRowData('user',['id'=>$_REQUEST['user_id']]);
					
					if($userDetail['boolean'] == 'true')
					{
						echo 'true';
					}
					else if($userDetail['boolean'] == 'false')
					{
						echo 'false';
					}
					
				}
				else
				{
					echo json_encode(['return'=>false,'msg'=>'`user_id` is required']);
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
