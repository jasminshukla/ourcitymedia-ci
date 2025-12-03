<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor extends CI_Controller {

    public function getVendors()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $active_response = [];
                $expired_response = [];
				$city_id = null;
				if(isset($_REQUEST['city_id'])){
					$city_id = $_REQUEST['city_id'];
				}
                $list = $this->website_model->getVendorResultData($city_id);
                // echo "<pre>";print_r($list);die();
        		foreach($list as $key => $val)
        		{
                    
        			$array = array(
        				'id' => $val['id'],
        				'vendor_id' => $val['vendor_unique_id'],
        				'name' => $val['name'],
        				'email' => $val['email'],
        				'country' => $val['country_name'],
        				'state' => $val['state_name'],
        				'city' => $val['city_name'],
        				'country_id' => $val['country'],
        				'state_id' => $val['state'],
        				'city_id' => $val['city'],
        				'address' => $val['address'],
        				'location' => $val['location'],
        				'contact_name' => $val['contact_name'],
        				'contact_mobile' => $val['contact_mobile'],
        				'qr_code' =>base_url('assets/uploads/'.$val['qr_file'].''),
        				'icon' =>base_url('assets/uploads/'.$val['icon'].''),
        				'banner' =>base_url('assets/uploads/'.$val['banner'].''),
        				'created' => date('d-m-Y',strtotime($val['created'])),
        			);
                    if(isset($_REQUEST['user_id'])){
                        $is_expired = checkSubscriptionExpirationByVendor($_REQUEST['user_id'],$val['id']);
                        $array['is_subscription_expired'] = $is_expired;
						$is_subscription_expired = $is_expired;
                        $array['hotel_plan_status'] = '';
                        $hotelSubscriptionData = $this->model->getRowData('subscription',['user_id'=>$_REQUEST['user_id'],'vendor_id'=>$val['id']]);
                        
                        if($hotelSubscriptionData){
                            $hotel_plan_id = $hotelSubscriptionData['plan_id'];
                            $array['hotel_plan_status'] = $this->model->getRowData('subscription_plans',['id'=>$hotel_plan_id])['is_disable'];
                        }
                    }else{
						$is_subscription_expired = 'expired';
                        $array['is_subscription_expired'] = 'expired';
                    }  
                    if($is_subscription_expired == 'active'){
						array_push($active_response,$array);
					}  
					if($is_subscription_expired == 'expired'){
						array_push($expired_response,$array);
					}          
                    $response = array_merge($active_response,$expired_response);
					
        			// array_push($response4,$array);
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
	public function getVendorById()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
				if($_REQUEST['vendor_id'] == get_setting()['vendor_id'])
    	    	{
					$response = [];
					$val = $this->website_model->getVendorRowData($_REQUEST['vendor_id']);
						
						$array = array(
							'id' => $val['id'],
							'vendor_id' => $val['vendor_unique_id'],
							'name' => $val['name'],
							'email' => $val['email'],
							'country' => $val['country_name'],
							'state' => $val['state_name'],
							'city' => $val['city_name'],
							'country_id' => $val['country'],
							'state_id' => $val['state'],
							'city_id' => $val['city'],
							'address' => $val['address'],
							'location' => $val['location'],
							'contact_name' => $val['contact_name'],
							'contact_mobile' => $val['contact_mobile'],
							'qr_code' =>base_url('assets/uploads/'.$val['qr_file'].''),
							'icon' =>base_url('assets/uploads/'.$val['icon'].''),
							'banner' =>base_url('assets/uploads/'.$val['banner'].''),
							'created' => date('d-m-Y',strtotime($val['created'])),
						);
						if(isset($_REQUEST['user_id'])){
							$is_expired = checkSubscriptionExpirationByVendor($_REQUEST['user_id'],$val['id']);
							$array['is_subscription_expired'] = $is_expired;
							$array['hotel_plan_status'] = '';
							$hotelSubscriptionData = $this->model->getRowData('subscription',['user_id'=>$_REQUEST['user_id'],'vendor_id'=>$val['id']]);
							
							if($hotelSubscriptionData){
								$hotel_plan_id = $hotelSubscriptionData['plan_id'];
								$array['hotel_plan_status'] = $this->model->getRowData('subscription_plans',['id'=>$hotel_plan_id])['is_disable'];
							}
						}else{
							$array['is_subscription_expired'] = 'expired';
						}  
					array_push($response,$array);
					echo json_encode(['return'=>true,'list'=>$response]);
				}
				else
				{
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
