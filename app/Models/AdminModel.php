<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\ConnectionInterface;

class AdminModel extends Model
{
	protected $table = 'user';


	function Settingdata()
	{
		$builder = $this->db->table('settingg');
		$builder->select('*');
		$builder->where('settingg_id', 1);
		return $builder->get()->getResult();
	}

	function userdata($user_id)
	{
		$builder = $this->db->table('user');
		$builder->select('*');
		$builder->where('id', $user_id);
		return $builder->get()->getResult();
	}
// 		function alljobpost($perPage, $offset)
// 	{
// 		$builder = $this->db->table('job_post');
//         $builder->select('job_post.*,user.full_name, state.state_name, city.city_name,category.cat_name');
// 	    $builder->join('user', 'user.id = job_post.post_for','left');
// 		$builder->join('state', 'state.state_id = job_post.state_id','left');
//         $builder->join('city', 'city.city_id = job_post.city_id','left');
//         $builder->join('category', 'category.cat_id = job_post.p_cat','left');
//             $builder->limit($perPage, $offset);

// 		return $builder->get()->getResult();
// 	}
	public function alljobpost($perPage, $offset)
{
    $builder = $this->db->table('job_post');
        $builder->select('job_post.*,user.full_name, state.state_name, city.city_name,category.cat_name');
	    $builder->join('user', 'user.id = job_post.post_for','left');
		$builder->join('state', 'state.state_id = job_post.state_id','left');
        $builder->join('city', 'city.city_id = job_post.city_id','left');
        $builder->join('category', 'category.cat_id = job_post.p_cat','left');
    $builder->limit($perPage, $offset);
    
    return $builder->get()->getResult();
}

		function feedata($student_id)
	{
		$builder = $this->db->table('tranction');
		$builder->select('*');
		$builder->where('user_id', $student_id);
		 $builder->join('user', 'user.id = tranction.user_id');
		return $builder->get()->getResult();
	}

	function Customerdata()
	{
		$builder = $this->db->table('user');
		$builder->select('*');
		return $builder->get()->getResult();
	}


	function UpdateSetting($data, $settingid)
	{
		$query = $this->db->table('settingg')->update($data, array('settingg_id' => $settingid));
		return $query;
	}

	function UpdateProfile($data, $user_id)
	{
		$query = $this->db->table('user')->update($data, array('id' => $user_id));
		return $query;
	}
	


	
	public function GetAllVendor($user_type, $perPage, $offset)
{
    $builder = $this->db->table('user');
    $builder->select('*');
    $builder->where('user.user_type', $user_type);
    $builder->limit($perPage, $offset);
    return $builder->get()->getResult();
}

public function countAllVendor($user_type)
{
    $builder = $this->db->table('user');
    $builder->where('user.user_type', $user_type);
    return $builder->countAllResults();
}
	public function countAlljobpost()
{
    $builder = $this->db->table('job_post');
    
    return $builder->countAllResults();
}
public function countAllcategory()
{
    $builder = $this->db->table('category');
    return $builder->countAllResults();
}	
	
	public function insertJobPost($data)
{
    // Insert job post data into the 'job_posts' table
    return $this->db->table('job_post')->insert($data);
}

	
	
	
	
	

    function GetAllCustomer($user_type)
    {
        $builder = $this->db->table('user');
        $builder->select('*');
        $builder->where('user.user_type', $user_type);
        return $builder->get()->getResult();
    }
    function Getvariation_attrtibute($pro_id)
    {
         $user = $this->db->table('variation');
          $user->where('product_id', $pro_id);
          $user->groupBy('product_id');
        return $query = $user->get()->getResult();
         
         
    }
     function Singlevendor($vendor_id)
    {
        $builder = $this->db->table('user');
        $builder->select('user.*, state.state_name, city.city_name');
        $builder->join('state', 'state.state_id = user.state_id','left');
        $builder->join('city', 'city.city_id = user.city_id','left');
        $builder->where('user.id', $vendor_id);
        return $builder->get()->getResult();
    }
  function Singlevendor1($vendor_id)
    {
        $builder = $this->db->table('job_post');
        $builder->select('*');
        $builder->where('job_post.id', $vendor_id);
        return $builder->get()->getResult();
    }
	function adduser($data)
	{
		$query = $this->db->table('user')->insert($data);
		return $query;
	}
	function deleteuser($user_id)
	{
		$query = $this->db->table('user')->delete(array('id' => $user_id));
		return $query;
	}
	function UserStatusActive($data, $user_id)
	{
		$query = $this->db->table('user')->update($data, array('id' => $user_id));
		return $query;
	}

	function updateUser($data, $id)

	{
		$query = $this->db->table('user')->update($data, array('id' => $id));
		return $query;
	}

	function GetAllstate()
	{
		$builder = $this->db->table('state');
		$builder->select('*');
		return $builder->get()->getResult();
	}

	function Addstate($data)
	{
		$query = $this->db->table('state')->insert($data);
		return $query;
	}

	function Deletestate($stateId)
	{
		$query = $this->db->table('state')->delete(array('state_id' => $stateId));
		return $query;
	}
	function Editstate($data, $stateid)
	{
		$query = $this->db->table('state')->update($data, array('state_id' => $stateid));
		return $query;
	}
	function GetAllcity()
	{
		$builder = $this->db->table('city');
		$builder->select('*');
		return $builder->get()->getResult();
	}

	function GetAllpincode()
	{
		$builder = $this->db->table('pincode');
		$builder->select('*');
		return $builder->get()->getResult();
	}


	function Getcity($state_id)
	{
		$builder = $this->db->table('city');
		$builder->select('*');
		$builder->where('state_id', $state_id);
		return $builder->get()->getResult();
	}

	function bannerdata()
	{
		$builder = $this->db->table('banner');
		$builder->select('*');
		$builder->orderBy('orderby', 'ASC');
		return $builder->get()->getResult();
	}
	function addbanner($data)
	{

		$query = $this->db->table('banner')->insert($data);
		return $query;
	}

	function DeleteBanner($BannerId)
	{
		$query = $this->db->table('banner')->delete(array('banner_id' => $BannerId));
		return $query;
	}
	function single_bannerdata($banner_id)
	{
		$builder = $this->db->table('banner');
		$builder->select('*');
		$builder->where('banner_id', $banner_id);
		return $builder->get()->getResult();
	}
	function Editbanner($data, $banner_id)
	{
		$query = $this->db->table('banner')->update($data, array('banner_id' => $banner_id));
		return $query;
	}
	function getAllCms()
	{
		$builder = $this->db->table('cms');
		$builder->select('*');
		return $builder->get()->getResult();
	}
	function AddPages($data)
	{
		$query = $this->db->table('cms')->insert($data);
		return $query;
	}

	function DeleteCsm($pageId)
	{
		$query = $this->db->table('cms')->delete(array('id' => $pageId));
		return $query;
	}
	function single_page($page_id)
	{
		$builder = $this->db->table('cms');
		$builder->select('*');
		$builder->where('id', $page_id);
		return $builder->get()->getResult();
	}

	function UpdatePages($data, $pageId)
	{
		$query = $this->db->table('cms')->update($data, array('id' => $pageId));
		return $query;
	}
	function gallery($center_id)
	{
		$builder = $this->db->table('gallery');
		$builder->select('*');
		$builder->where('product_id', $center_id);
		return $builder->get()->getResult();
	}
	function getcategory()
	{
		$builder = $this->db->table('category');
		$builder->select('*');
		return $builder->get()->getResult();
	}
	function addCategory($data)
	{
		$query = $this->db->table('category')->insert($data);
		return $query;
	}
	function DeleteCategory($cat_id)
	{
		$query = $this->db->table('category')->delete(array('cat_id' => $cat_id));
		return $query;
	}
	function catsingle_data($cat_id)
	{
		$builder = $this->db->table('category');
		$builder->select('*');
		$builder->where('cat_id', $cat_id);
		return $builder->get()->getResult();
	}

	function updateCategory($data, $cid)
	{
		$query = $this->db->table('category')->update($data, array('cat_id' => $cid));
		return $query;
	}

	function Product_Category($pro_id)
	{
		$builder = $this->db->table('product_category ');
		$builder->select('*');
		$builder->where('product_id', $pro_id);
		return $builder->get()->getResult();
	}
	function insertgallery($data3)
	{ {
			$query = $this->db->table('gallery')->insert($data3);
			return $query;
		}
	}

	function Updateproduct($data, $data1, $productid)
	{
		$query = $this->db->table('product')->update($data, array('product_id' => $productid));
		$query = $this->db->table('product_category')->delete(array('product_id' => $productid));


		foreach ($data1 as $data1) {
			$inserteddata = [
				'product_id' => $productid,
				'category_id' => $data1['category_id'],
			];


			$query = $this->db->table('product_category')->insert($inserteddata);
		}
		return $query;
	}
	function Allproduct()
	{
		$builder = $this->db->table('product');
		$builder->select('*');
		$builder->orderBy('created_date', 'DESC');
		return $builder->get()->getResult();
	}
	
	function Pendingproduct()
	{
		$builder = $this->db->table('product');
		$builder->select('*');
		$builder->where('approve', 0);
		return $builder->get()->getResult();
	}
	
	function Allproductdata($product_id)
	{
		$builder = $this->db->table('product');
		$builder->select('*');
		$builder->where('product_id', $product_id);
		return $builder->get()->getResult();
	}
	function allBrands()
	{
		$builder = $this->db->table('brands');
		$builder->select('*');
		return $builder->get()->getResult();
	}


	function addbrand($data)
	{
		$query = $this->db->table('brands')->insert($data);
		return $query;
	}
	function brandstatus($data, $brand_id)
	{
		$query = $this->db->table('brands')->update($data, array('brands_id' => $brand_id));
		return $query;
	}
	function DeleteBrand($brabdId)
	{
		$query = $this->db->table('brands')->delete(array('brands_id' => $brabdId));
		return $query;
	}
	function EditBrand($data, $brandId)
	{
		$query = $this->db->table('brands')->update($data, array('brands_id' => $brandId));
		return $query;
	}
		function Gallerydata($pro_id)
	{
		$builder = $this->db->table('gallery');
		$builder->select('*');
		$builder->where('product_id', $pro_id);
		return $builder->get()->getResult();
	}
	function GetCupon()
    {
       	$builder = $this->db->table('coupon_code');
		$builder->select('*');
		return $builder->get()->getResult(); 
    }	
	
	function AddCuponCode($data)
	{
		$query = $this->db->table('coupon_code')->insert($data);
		return $query;
	}
	
	function EditCuponCode($data, $cupn_id)
	{
	    $query = $this->db->table('coupon_code')->update($data, array('coupon_code_id' => $cupn_id));
		return $query;
	}
	
    function deletecupon($cuponId)
    {
        $query = $this->db->table('coupon_code')->delete(array('coupon_code_id' => $cuponId));
		return $query;
    }
	
		function orderdtl()
	{
		$builder = $this->db->table('orders');
		$builder->select('*');
		$builder->groupBy('order_id');
		return $builder->get()->getResult();
	}
	
	function IteamDetails($order_id)
	{
		$builder = $this->db->table('orders');
		$builder->select('*');
		$builder->where('order_id', $order_id);
		return $builder->get()->getResult();
	}
	
		function getsingleaddress($addre_id)
	{
		$builder = $this->db->table('address');
		$builder->select('*');
		$builder->where('address_id', $addre_id);
		return $builder->get()->getResult();
	}
	
	function get_attribute_data($product_id)
{
    $builder = $this->db->table('attribute');
    $builder->select('attribute_id, attribute_name');
    $builder->where('product_id', $product_id);
    return $builder->get()->getResult();
}

function get_variation_data($product_id)
{
    $builder = $this->db->table('variation');
    $builder->select('variation_id, variation_name, variation_price, attribute_id');
    $builder->where('product_id', $product_id);
    return $builder->get()->getResult();
}



	function get_custattribute_data($product_id)
{
    $builder = $this->db->table('cust_attribute');
    $builder->select('*');
    $builder->where('cust_product_id', $product_id);
    return $builder->get()->getResult();
}

function get_custvariation_data($product_id)
{
    $builder = $this->db->table('cust_variation');
    $builder->select('*');
    $builder->where('custproduct_id', $product_id);
    return $builder->get()->getResult();
}



function Shipping()
	{
	   $builder = $this->db->table('shipping');
		$builder->select('*');
		return $builder->get()->getResult();
	}
function Getpin($cityDiv)
	{
		$builder = $this->db->table('pincode');
		$builder->select('*');
		$builder->where('city_id', $cityDiv);
		return $builder->get()->getResult();
	}

public function AddProduct($data)
    {
        // Insert data into the 'products' table
        $this->db->table('product')->insert($data);
        
        // Return the last insert ID
        return $this->db->insertID();
    }
	
function single_product_data($pro_id)
{
		$builder = $this->db->table('product');
		$builder->select('*');
		$builder->where('product_id', $pro_id);
		return $builder->get()->getResult();
	}
function getselectedcategory($pro_id)
	{
		$builder = $this->db->table(' product_category');
		$builder->select('*');
		$builder->where('product_id', $pro_id);
		$builder->join('category', 'category.cat_id = product_category.category_id');
		return $builder->get()->getResult();
	}
	
	function getAllBlog()
	{
		$builder = $this->db->table('blog');
		$builder->select('*');
		return $builder->get()->getResult();
	}

	function AddBlog($data)
	{
		$query = $this->db->table('blog')->insert($data);
		return $query;
	}
	function DeleteBlog($blog_id)
	{
		$query = $this->db->table('blog')->delete(array('blog_id' => $blog_id));
		return $query;
	}

	function singleBlog($blog_id)
	{
		$builder = $this->db->table('blog');
		$builder->select('*');
		$builder->where('blog_id', $blog_id);
		return $builder->get()->getResult();
	}
	function UpdateBlog($data, $blog_id)
	{
		$query = $this->db->table('blog')->update($data, array('blog_id' => $blog_id));
		return $query;
	}
	
	public function pricevariationdata($pro_id)
{
    $builder = $this->db->table('price_varition');
    $builder->select('price_varition.*, GROUP_CONCAT(variation.variation_name) AS variation_names');
    $builder->join('variation', "FIND_IN_SET(variation.variation_id = price_varition.variation_value)");
    $builder->where('price_varition.product_id', $pro_id);
    $builder->groupBy('price_varition.price_varition_id');
    
    return $builder->get()->getResult();
}

	public function pricecustomizationdata($pro_id)
{
    $builder = $this->db->table('price_customization');
    $builder->select('price_customization.*, GROUP_CONCAT(cust_variation.custvariation_name) AS cvariation_names');
    $builder->join('cust_variation', "FIND_IN_SET(cust_variation.cust_varid = price_customization.variation_value)");
    $builder->where('price_customization.product_id', $pro_id);
    $builder->groupBy('price_customization.id');
    
    return $builder->get()->getResult();
}
	function Addproject($data)
	{
		$query = $this->db->table('project')->insert($data);
		return $query;
	}
	public function GetAllprojectdata($perPage, $offset)
{
    $builder = $this->db->table('project');
    $builder->select('*');
    $builder->limit($perPage, $offset);
    return $builder->get()->getResult();
}

    public function countAllProject()
{
    $builder = $this->db->table('project');
    return $builder->countAllResults();
}
   public function addBuyer($data)
{
    $this->db->table('buyers')->insert($data);
}
	public function GetAllbuyerdata($perPage, $offset)
{
    $builder = $this->db->table('buyers');
    $builder->select('buyers.*,project.pro_name');
    $builder->join('project', 'project.pro_id = buyers.p_id','left');
    $builder->limit($perPage, $offset);
    return $builder->get()->getResult();
}
	public function GetAllbuyerdata1()
{
    $builder = $this->db->table('buyers');
    $builder->select('*');
    return $builder->get()->getResult();
}
    public function countAllbuyer()
{
    $builder = $this->db->table('buyers');
    return $builder->countAllResults();
}
	public function GetAllprojectdata1()
{
    $builder = $this->db->table('project');
    $builder->select('*');
    $builder->where('status', 1);
    return $builder->get()->getResult();
}
   public function addSeller($data)
{
    $this->db->table('seller')->insert($data);
}
	public function GetAllsellerdata($perPage, $offset)
{
    $builder = $this->db->table('seller');
    $builder->select('seller.*,project.pro_name');
    $builder->join('project', 'project.pro_id = seller.p_id','left');
    $builder->limit($perPage, $offset);
    return $builder->get()->getResult();
}
	public function GetAllsellerdata1()
{
    $builder = $this->db->table('seller');
    $builder->select('*');
    return $builder->get()->getResult();
}
    public function countAllseller()
{
    $builder = $this->db->table('seller');
    return $builder->countAllResults();
}
	public function GetAllpaymrentType1()
{
    $builder = $this->db->table('expense_paymenttype');
    $builder->select('*');
    $builder->where('status', 1);
    return $builder->get()->getResult();
}
//     public function countAllReceived()
// {
//     $builder = $this->db->table('seller');
//     $builder->select('*');
//     $builder->where('payment_mood', 1);
//     return $builder->countAllResults();
// }
//     public function countAllRefaund()
// {
//     $builder = $this->db->table('seller');
//     $builder->select('*');
//     $builder->where('payment_mood', 2);
//     return $builder->countAllResults();
// }
// 	public function GetAllReceivedPayment()
// {
//     $builder = $this->db->table('seller_payments');
//     $builder->select('seller_payments.*, seller.s_name, project.pro_name');
//     $builder->join('seller', 'seller.s_id = seller_payments.seller_id', 'left');
//     $builder->join('project', 'project.pro_id = seller_payments.p_id', 'left');   
//     $builder->where('seller_payments.payment_mood', 1);
//     return $builder->get()->getResult();
// }
// 	public function GetAllRefaundPayment()
// {
//     $builder = $this->db->table('seller_payments');
//     $builder->select('seller_payments.*, seller.s_name, project.pro_name');
//     $builder->join('seller', 'seller.s_id = seller_payments.seller_id', 'left');
//     $builder->join('project', 'project.pro_id = seller_payments.p_id', 'left');   
//     $builder->where('seller_payments.payment_mood', 2);
//     return $builder->get()->getResult();
// }
	public function GetAllpaymrentType()
{
    $builder = $this->db->table('expense_paymenttype');
    $builder->select('*');
    return $builder->get()->getResult();
}
public function addexpense($data)
{
    return $this->db->table('expenses')->insert($data);
}
public function GetAllexpensedata($perPage = null, $offset = null, $from_date = null, $to_date = null,$payment_type = null)
{
    $builder = $this->db->table('expenses');
    $builder->select('expenses.*, expense_paymenttype.type_name,user.full_name as username,user.user_name');
    $builder->join('expense_paymenttype', 'expense_paymenttype.paymenttype_id = expenses.payment_typeid', 'left');
    $builder->join('user', 'user.id = expenses.user_id', 'left');

    // Apply date filters if provided
    if ($from_date && $to_date) {
        $builder->where('expenses.date >=', $from_date);
        $builder->where('expenses.date <=', $to_date);
    }
   if (!empty($payment_type)) {
        $builder->where('expenses.payment_typeid', $payment_type);
    }
    // Only apply limit if both $perPage and $offset are provided
    if (!is_null($perPage) && !is_null($offset)) {
        $builder->limit($perPage, $offset);
    }

    return $builder->get()->getResult();
}

public function countAllexpense($from_date = null, $to_date = null)
{
    $builder = $this->db->table('expenses');

    // Apply date filters if provided
    if ($from_date && $to_date) {
        $builder->where('expenses.date >=', $from_date);
        $builder->where('expenses.date <=', $to_date);
    }

    return $builder->countAllResults();
}
public function AddexpenceMaster($data)
{
    $this->db->table('expense_paymenttype ')->insert($data);
}
public function addbuyer_payment($data)
{
    $this->db->table('buyer_payments')->insert($data);
}
public function GetAllbuyerPaymentdata($perPage = null, $offset = null, $from_date = null, $to_date = null,$buyer_id = null,$p_id = null)
{
    $builder = $this->db->table('buyer_payments');
    $builder->select('buyer_payments.*, buyers.buyer_name,project.pro_name');
    $builder->join('project', 'project.pro_id = buyer_payments.p_id','left');
    $builder->join('buyers', 'buyers.buyer_id = buyer_payments.byer_id', 'left');

    // Apply date filters if provided
    if ($from_date && $to_date) {
        $builder->where('buyer_payments.date >=', $from_date);
        $builder->where('buyer_payments.date <=', $to_date);
    }
    // Filter by Seller ID
    if (!empty($buyer_id)) {
        $builder->where('buyer_payments.byer_id', $buyer_id);
    }

    // Filter by Project ID
    if (!empty($p_id)) {
        $builder->where('buyer_payments.p_id', $p_id);
    }
    // Only apply limit if both $perPage and $offset are provided
    if (!is_null($perPage) && !is_null($offset)) {
        $builder->limit($perPage, $offset);
    }

    return $builder->get()->getResult();
}

public function countAllbuyerPayment($from_date = null, $to_date = null)
{
    $builder = $this->db->table('buyer_payments');

    // Apply date filters if provided
    if ($from_date && $to_date) {
        $builder->where('buyer_payments.date >=', $from_date);
        $builder->where('buyer_payments.date <=', $to_date);
    }

    return $builder->countAllResults();
}


public function addseller_payment($data)
{
    $this->db->table('seller_payments')->insert($data);
}
public function GetAllsellerPaymentdataFiltered($perPage = null, $offset = null, $from_date = null, $to_date = null, $seller_id = null, $pro_id = null, $payment_mood = null)
{
    $builder = $this->db->table('seller_payments');
    $builder->select('seller_payments.*, seller.s_name, project.pro_name');
    $builder->join('seller', 'seller.s_id = seller_payments.seller_id', 'left');
    $builder->join('project', 'project.pro_id = seller_payments.p_id', 'left');

    // Filter by Date Range
    if (!empty($from_date) && !empty($to_date)) {
        $builder->where('seller_payments.date >=', $from_date);
        $builder->where('seller_payments.date <=', $to_date);
    }

    // Filter by Seller ID
    if (!empty($seller_id)) {
        $builder->where('seller_payments.seller_id', $seller_id);
    }

    // Filter by Project ID
    if (!empty($pro_id)) {
        $builder->where('seller_payments.p_id', $pro_id);
    }

    // Filter by Payment Mood
    if (!empty($payment_mood)) {
        $builder->where('seller_payments.payment_mood', $payment_mood);
    }

    // Pagination Limit
    if (!is_null($perPage) && !is_null($offset)) {
        $builder->limit($perPage, $offset);
    }

    return $builder->get()->getResult();
}

	
function singlepayment($pro_id)
{
		$builder = $this->db->table('seller_payments');
    $builder->select('seller_payments.*, seller.s_name, project.pro_name');
    $builder->join('seller', 'seller.s_id = seller_payments.seller_id', 'left');
    $builder->join('project', 'project.pro_id = seller_payments.p_id', 'left');
    $builder->where('seller_payments.id', $pro_id);
		return $builder->get()->getResult();
	}
public function countAllsellerPaymentFiltered($from_date = null, $to_date = null)
{
    $builder = $this->db->table('seller_payments');

    // Apply date filters
    if ($from_date && $to_date) {
        $builder->where('seller_payments.date >=', $from_date);
        $builder->where('seller_payments.date <=', $to_date);
    }

    return $builder->countAllResults();
}


public function GetAllsellerPaymentdataFiltered1($perPage, $offset, $from_date, $to_date)
{
    $builder = $this->db->table('seller_payments');
    $builder->select('seller_payments.*, seller.s_name,project.pro_name');
    $builder->join('seller', 'seller.s_id = seller_payments.seller_id', 'left');
    $builder->join('project', 'project.pro_id = seller_payments.p_id', 'left');
    $builder->where('seller_payments.date >=', $from_date);
    $builder->where('seller_payments.date <=', $to_date);
    
    if ($perPage > 0) {
        $builder->limit($perPage, $offset);
    }

    return $builder->get()->getResult();
}


//     public function countAllsellerPayment()
// {
//     $builder = $this->db->table('seller_payments');
//     return $builder->countAllResults();
// }
}
