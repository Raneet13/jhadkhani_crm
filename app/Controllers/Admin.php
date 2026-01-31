<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\AdminModel;
use App\Models\CommonModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Dompdf\Dompdf;
use Dompdf\Options;

class Admin extends BaseController
{
	public function __construct()
	{
		$db = db_connect();
		$this->db = db_connect();
		
		$this->AdminModel = new AdminModel(db_connect());
		$this->CommonModel = new CommonModel(db_connect());
		$this->session = session();
		helper(['form', 'url', 'validation']);
	}
	
	protected function loadCommonData($user_id)
    {
        $data = [];
        $data['setting'] = $this->CommonModel->Settingdata();
        $data['singleuser'] = $this->CommonModel->userdata(user_id: $user_id);
        return $data;
    }
    
	public function index()
	{
		return view('admin/login');
	}
	
	function loginAuth()
	{

		$session = session();
		$AdminModel = new AdminModel();
		$username = $this->request->getVar('username');
		$password = base64_encode(base64_encode($this->request->getVar('password')));

		$data = $AdminModel->where('user_name', $username)->first();

// 		echo "<pre>";
// 		Print_r ($data);exit;
		if ($data) {
			$pass = $data['password'];
			$status = $data['status'];
			//$authenticatePassword = password_verify($password, $pass);

			if ($pass == $password and $status = 1) {
				$ses_data = [
					'user_id' => $data['id'],
					'fullname' => $data['full_name'],
					'email' => $data['email'],
					'isLoggedIn' => TRUE
				];
				$session->set($ses_data);
				return redirect()->to('admin/Dashboard');
			} else {
				$session->setFlashdata('msg', 'Password is incorrect.');
				return redirect()->to('admin/');
			}
		} else {
			$session->setFlashdata('msg', 'username does not exist.');
			return redirect()->to('admin/');
		}
	}
	
	function profile()
	{

		if ($this->session->get('user_id')) {

			$user_id = $this->session->get('user_id');

			$data['setting'] = $this->AdminModel->Settingdata();
			$data['singleuser'] = $this->AdminModel->userdata($user_id);


			return view('admin/profile_vw', $data);
		} else {
			return redirect()->to('admin/');
		}
	}
	
	function pro()
	{

		if ($this->session->get('user_id')) {

			$user_id = $this->session->get('user_id');

			$data['setting'] = $this->AdminModel->Settingdata();
			$data['singleuser'] = $this->AdminModel->userdata($user_id);


			$rules = [
				'fullname' => 'required|min_length[3]',
				'email' => 'required|valid_email',
				'contact' => 'required|numeric|max_length[10]',
				'username' => 'required|min_length[5]',
				'password' => 'required|min_length[6]',

			];

			if ($this->validate($rules)) {
				$fullname = $this->request->getPost('fullname');
				$email = $this->request->getPost('email');
				$contact = $this->request->getPost('contact');
				$username = $this->request->getPost('username');
				$password = base64_encode(base64_encode($this->request->getVar('password')));

				$file = $this->request->getFile('img');
				if ($file->isValid() && !$file->hasMoved()) {
					$imagename = $file->getRandomName();
					$file->move('uploads/', $imagename);
				} else {
					$imagename = "";
				}

				if ($imagename != '') {
					$data = [
						'full_name' => $fullname,
						'email' => $email,
						'contact_no' => $contact,
						'user_name' => $username,
						'password' => $password,
						'profile_image' => $imagename,
					];
				} else {
					$data = [
						'full_name' => $fullname,
						'email' => $email,
						'contact_no' => $contact,
						'user_name' => $username,
						'password' => $password,
					];
				}

				$this->AdminModel->UpdateProfile($data, $user_id);

				return redirect()->to('admin/profile');
			} else {
				$data['validation'] = $this->validator;
				return view('admin/profile_vw', $data);
			}
		} else {
			return redirect()->to('admin/');
		}
	}
	
	function setting()
	{

		if ($this->session->get('user_id')) {
			$user_id = $this->session->get('user_id');

			$data['setting'] = $this->AdminModel->Settingdata();
			$data['singleuser'] = $this->AdminModel->userdata($user_id);

			return view('admin/Setting_vw', $data);
		} else {
			return redirect()->to('admin/');
		}
	}
	
	function updatesetting()
	{
		$settingid = $this->request->getPost('settingid');
		$title = $this->request->getPost('title');
		$tagline = $this->request->getPost('tagline');
		$desc = $this->request->getPost('desc');
		$facebook = $this->request->getPost('facebook');
		$tweeter = $this->request->getPost('tweeter');
		$google = $this->request->getPost('google');
		$linkdin = $this->request->getPost('linkdin');
		$instagram = $this->request->getPost('instagram');
		$file = $this->request->getFile('img');
		if ($file->isValid() && !$file->hasMoved()) {
			$imagename = $file->getRandomName();
			$file->move('uploads/', $imagename);
		} else {
			$imagename = "";
		}
		if ($imagename != '') {
			$data = [
				'title' => $title,
				'tagline' => $tagline,
				'description' => $desc,
				'facebook' => $facebook,
				'tweeter' => $tweeter,
				'google' => $google,
				'linkdin' => $linkdin,
				'instagram' => $instagram,
				'logo' => $imagename
			];
		} else {
			$data = [
				'title' => $title,
				'tagline' => $tagline,
				'description' => $desc,
				'facebook' => $facebook,
				'tweeter' => $tweeter,
				'google' => $google,
				'linkdin' => $linkdin,
				'instagram' => $instagram
			];
		}
		//echo "<pre>";
		//print_r($data);exit;

		$this->AdminModel->UpdateSetting($data, $settingid);
		return redirect()->to('admin/Setting');
	}
	
	public function Logout()
	{
		$session = session();
		$session->destroy();
		return redirect()->to('/admin');
	}
	
	function dashboard()
	{

		if ($this->session->get('user_id')) {

			$user_id = $this->session->get('user_id');
			$data = $this->loadCommonData($user_id);
		    $data['total'] = $this->AdminModel->countAllVendor(3);
		    $data['totals'] = $this->AdminModel->countAllVendor(4);
		    $data['totalss'] = $this->AdminModel->countAlljobpost();
		    $data['category'] = $this->AdminModel->countAllcategory();

// print_r($data['total']);exit;
			return view('admin/dashboard_vw', $data);
		} else {
			return redirect()->to('admin/');
		}
	}
	
	function Subadmin()
	{
		if ($this->session->get('user_id')) {

			$user_id = $this->session->get('user_id');
			$data = $this->loadCommonData($user_id);
			$data['allsubadmin'] = $this->AdminModel->GetAllCustomer(2);
			
			return view('admin/sub_admin_vw', $data);
		} else {
			return redirect()->to('admin/');
		}
	}
	
	function addsubadmin()
	{
		if ($this->session->get('user_id')) {

			$user_id = $this->session->get('user_id');
			$data = $this->loadCommonData($user_id);
			$data['allsubadmin'] = $this->AdminModel->GetAllCustomer(2);
			$rules = [
				'name' => 'required|min_length[3]',
				'email' => 'required|valid_email|is_unique[user.email]',
				'contact' => 'required|numeric|max_length[10]|is_unique[user.contact_no]',
				'username' => 'required|max_length[10]|is_unique[user.user_name]',
				'password' => 'required|min_length[6]',
			];

			if ($this->validate($rules)) {
				$file = $this->request->getFile('img');
				if ($file->isValid() && !$file->hasMoved()) {
					$imagename = $file->getRandomName();
					$file->move('uploads/', $imagename);
				} else {
					$imagename = "";
				}


				$data = [
					'full_name' => $this->request->getVar('name'),
					'email'  => $this->request->getVar('email'),
					'user_name'  => $this->request->getVar('username'),
					'contact_no'  => $this->request->getVar('contact'),
					'password'  => base64_encode(base64_encode($this->request->getVar('password'))),
					'profile_image'  => $imagename,
					'status'  => 1,
					'user_type'  => 2
				];

				$this->AdminModel->adduser($data);
				return redirect()->to('admin/Subadmin');
			} else {
				$data['validation'] = $this->validator;
				echo view('admin/sub_admin_vw', $data);
			}
		} else {
			return redirect()->to('admin/');
		}
	}
	
	function deleteSubadmin()
	{
		if ($this->session->get('user_id')) {
			$user_id = $this->request->getVar('user_id');
			$this->AdminModel->deleteuser($user_id);
			return redirect()->to('admin/Subadmin');
		} else {
			return redirect()->to('admin/');
		}
	}
	
	function statusBlock()
	{
		$user_id = $this->request->uri->getSegment(3);
		$data = [
			'status'  => 0
		];
		$this->AdminModel->UserStatusActive($data, $user_id);
		redirect('/', 'refresh');
	}
	
	function statusActive()
	{
		$user_id = $this->request->uri->getSegment(3);
		$data = [
			'status'  => 1
		];
		$this->AdminModel->UserStatusActive($data, $user_id);
		return redirect()->to('admin/Subadmin');
	}
	
	function editsubadmin()
	{
		if ($this->session->get('user_id')) {

			$id = $this->request->getPost('id');
			$name = $this->request->getPost('name');
			$email = $this->request->getPost('email');
			$contact = $this->request->getPost('contact');
			$username = $this->request->getPost('username');
			$password = base64_encode(base64_encode($this->request->getVar('password')));

			$CountEmail = $this->db->query("SELECT * FROM user  where email='$email' and id!='$id' ")->getResult();
			$CountContact = $this->db->query("SELECT * FROM user  where contact_no='$contact' and id!='$id' ")->getResult();
			$CountUsername = $this->db->query("SELECT * FROM user  where user_name='$username' and id!='$id' ")->getResult();
			if (count($CountEmail) == 0) {
				if (count($CountContact) == 0) {

					if (count($CountUsername) == 0) {
						$file = $this->request->getFile('img');
						if ($file->isValid() && !$file->hasMoved()) {
							$imagename = $file->getRandomName();
							$file->move('uploads/', $imagename);
						} else {
							$imagename = "";
						}


						if ($imagename) {
							$data = [
								'full_name' => $name,
								'email'  => $email,
								'user_name'  => $username,
								'contact_no'  => $contact,
								'password'  => $password,
								'profile_image'  => $imagename,
								'status'  => 1,
								'user_type'  => 2
							];
						} else {

							$data = [
								'full_name' => $name,
								'email'  => $email,
								'user_name'  => $username,
								'contact_no'  => $contact,
								'password'  => $password,
								'status'  => 1,
								'user_type'  => 2
							];
						}

						$this->AdminModel->updateUser($data, $id);
						return redirect()->to('admin/Subadmin');
					} else {
						$this->session->setFlashdata('msg', 'Username  Already  exist.');
						$this->session->setFlashdata('uid', $id);
					}
				} else {
					$this->session->setFlashdata('msg', 'Contact Number  Already  exist.');
					$this->session->setFlashdata('uid', $id);
				}
			} else {
				$this->session->setFlashdata('msg', 'Email Already  exist.');
				$this->session->setFlashdata('uid', $id);
			}


			return redirect()->to('admin/Subadmin');
		} else {
			return redirect()->to('admin/');
		}
	}
	
	function role()
	{
		if ($this->session->get('user_id')) {

			$user_id = $this->session->get('user_id');
			//	if ($this->session->get('user_type')!=1 AND $this->session->get('user_type')!=2 ){return redirect()->to('admin/');}
			$data = $this->loadCommonData($user_id);
			$data['allsubadmin'] = $this->AdminModel->GetAllCustomer(2);
			$id = $this->request->getVar('id');
			$role = $this->request->getVar('role[]');

			$job = implode(',', $role);

			$data = [
				'roles' => $job,
			];

			$this->db->table('user')->update($data, array('id' => $id));

			return redirect()->to('admin/Subadmin');
		} else {
			return redirect()->to('Admin/');
		}
	}
	
    function project()
	{
		if ($this->session->get('user_id')) {
			$user_id = $this->session->get('user_id');
		    $perPage = 10;
            $page = $this->request->getVar('page') ?? 1;
            $offset = ($page - 1) * $perPage;
			$data = $this->loadCommonData($user_id);
			$data['Allproject'] = $this->AdminModel->GetAllprojectdata($perPage, $offset);
            $total = $this->AdminModel->countAllProject();
            $pager = \Config\Services::pager();
            $data['pager'] = $pager->makeLinks($page, $perPage, $total, 'default_full');
			return view('admin/project_vw', $data);
		} else {
			return redirect()->to('admin/');
		}
	}
	function addproject()
	{
		if ($this->session->get('user_id')) {
			$user_id = $this->session->get('user_id');
			$pro_name = $this->request->getPost('pro_name');
			$address = $this->request->getPost('address');
			
			$data = [
				'pro_name' => $pro_name,
				'address' => $address,
				'status' =>1
			];

			$this->AdminModel->Addproject($data);
			return redirect()->to('admin/project');
		} else {
			return redirect()->to('admin/');
		}
	}
	function editproject()
	{
		if ($this->session->get('user_id')) {
			$pro_id = $this->request->getPost('pro_id');
			$pro_name = $this->request->getPost('pro_name');
			$address = $this->request->getPost('address');
			$Countproject = $this->db->query("SELECT * FROM project  where pro_name='$pro_name' and pro_id!='$pro_id' ")->getResult();
// print_r($Countstate);exit;
			if (count($Countproject) == 0) {
				$data = [
					'pro_name' => $pro_name,
					'address' =>$address,
				];
		$this->db->table('project')->update($data, array('pro_id' => $pro_id));
			} else {
				$this->session->setFlashdata('msg', 'Project Already  exist.');
				$this->session->setFlashdata('uid', $i_id);
			}
			return redirect()->to('admin/project');
		} else {
			return redirect()->to('admin/');
		}
	}
	function deleteproject()
	{
		$pro_id = $this->request->getPost('user_id');
		$this->db->table('project')->delete(array('pro_id' => $pro_id));
		return redirect()->to('admin/project');
	}
	 public function statusproject()
	{
		$pro_id = $this->request->getPost('pro_id');
		$pro_status = $this->request->getPost('pro_status');
		$data = [
			'status'  => $pro_status
		];
		$this->db->table('project')->update($data, array('pro_id' => $pro_id));
		return redirect()->to('Admin/project');
	}
	
    function buyer()
	{

		if ($this->session->get('user_id')) {
			$user_id = $this->session->get('user_id');
	        $perPage = 10;
            $page = $this->request->getVar('page') ?? 1;
            $offset = ($page - 1) * $perPage;
			$data = $this->loadCommonData($user_id);
			$data['Allproject'] = $this->AdminModel->GetAllprojectdata1();
			$data['Allbuyer'] = $this->AdminModel->GetAllbuyerdata($perPage, $offset);
            $total = $this->AdminModel->countAllbuyer();
            $pager = \Config\Services::pager();
            $data['pager'] = $pager->makeLinks($page, $perPage, $total, 'default_full');		
            return view('admin/buyer_vw', $data);
		} else {
			return redirect()->to('admin/');
		}
	}
public function addbuyer()
{
    if ($this->session->get('user_id')) {
        $validationRules = [
            'name'    => 'required',
            'email'   => 'required|valid_email',
            'contact' => 'required|is_unique[buyers.contact]',
            'alt_c_no' => 'required',
            'p_id'    => 'required',
            'remark'  => 'required'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->to(base_url('admin/buyer'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'p_id'        => $this->request->getPost('p_id'),
            'buyer_name'  => $this->request->getPost('name'),
            'email'       => $this->request->getPost('email'),
            'contact'     => $this->request->getPost('contact'),
            'alt_c_no'    => $this->request->getPost('alt_c_no'),
            'remark'      => $this->request->getPost('remark'),
            'status'      => 1
        ];

        $this->AdminModel->addBuyer($data);
        return redirect()->to(base_url('admin/buyer'))->with('success', 'Buyer added successfully');
    } else {
        return redirect()->to(base_url('admin/'));
    }
}


    public function editbuyer()
    {
        if ($this->session->get('user_id')) {
            $b_id = $this->request->getPost('b_id'); 
            $p_id = $this->request->getPost('p_id'); 
            $buyer_name = $this->request->getPost('name');
            $email = $this->request->getPost('email');
            $contact = $this->request->getPost('contact');
            $alt_c_no = $this->request->getPost('alt_c_no');
            $remark = $this->request->getPost('remark');
    
            // Check for duplicate buyer names (excluding the current buyer)
            $Countproject = $this->db->query("SELECT * FROM buyers WHERE buyer_name='$buyer_name' AND buyer_id != '$b_id'")->getResult();
    
            if (count($Countproject) == 0) {
                $data = [
                    'p_id' => $p_id,
                    'buyer_name' => $buyer_name,
                    'email' => $email,
                    'contact' => $contact,
                    'alt_c_no' => $alt_c_no,
                    'remark' => $remark,
                ];
                $this->db->table('buyers')->update($data, ['buyer_id' => $b_id]);
                $this->session->setFlashdata('msg', 'Buyer details updated successfully.');
            } else {
                $this->session->setFlashdata('msg', 'Buyer name already exists.');
            }
    
            return redirect()->to('admin/buyer');
        } else {
            return redirect()->to('admin/'); 
        }
}
	function deletebuyer()
	{
		$b_id = $this->request->getPost('user_id');
		$this->db->table('buyers')->delete(array('buyer_id' => $b_id));
		return redirect()->to('admin/buyer');
	}
	 public function statusbuyer()
	{
		$b_id = $this->request->getPost('b_id');
		$b_status = $this->request->getPost('b_status');
		$data = [
			'status'  => $b_status
		];
		$this->db->table('buyers')->update($data, array('buyer_id' => $b_id));
		return redirect()->to('Admin/buyer');
	}
	
	function seller()
	{

		if ($this->session->get('user_id')) {
			$user_id = $this->session->get('user_id');
			$data = $this->loadCommonData($user_id);
			$perPage = 10;
            $page = $this->request->getVar('page') ?? 1;
            $offset = ($page - 1) * $perPage;
			$data = $this->loadCommonData($user_id);
			$data['Allproject'] = $this->AdminModel->GetAllprojectdata1();
			$data['Allseller'] = $this->AdminModel->GetAllsellerdata($perPage, $offset);
            $total = $this->AdminModel->countAllseller();
            $pager = \Config\Services::pager();
            $data['pager'] = $pager->makeLinks($page, $perPage, $total, 'default_full');
			return view('admin/seller_vw', $data);
		} else {
			return redirect()->to('admin/');
		}
	}
 public function addseller()
{
    if (!$this->session->get('user_id')) {
        return redirect()->to('admin/');
    }

    $db = \Config\Database::connect();
    $validationRules = [
        'name'      => 'required',
        'email'     => 'permit_empty|valid_email',
        'contact'   => 'required|is_unique[seller.contact]',
        'alt_c_no'  => 'required',
        'p_id'      => 'required',
        'remark'    => 'required'
    ];

    if (!$this->validate($validationRules)) {
        return redirect()->to('admin/seller')->withInput()->with('errors', $this->validator->getErrors());
    }

    // Insert data
    $data = [
        'p_id'     => $this->request->getPost('p_id'),
        's_name'   => $this->request->getPost('name'),
        'email'    => $this->request->getPost('email'),
        'contact'  => $this->request->getPost('contact'),
        'alt_c_no' => $this->request->getPost('alt_c_no'),
        'remark'   => $this->request->getPost('remark'),
        'status'   => 1
    ];

    $db->table('seller')->insert($data);

    return redirect()->to('admin/seller')->with('success', 'Seller added successfully.');
}


    public function editseller()
    {
        if ($this->session->get('user_id')) {
            $s_id = $this->request->getPost('s_id'); 
            $p_id = $this->request->getPost('p_id'); 
            $s_name = $this->request->getPost('name');
            $email = $this->request->getPost('email');
            $contact = $this->request->getPost('contact');
            $alt_c_no = $this->request->getPost('alt_c_no');
            $remark = $this->request->getPost('remark');
            $Countseller = $this->db->query("SELECT * FROM seller WHERE s_name='$s_name' AND s_id != '$s_id'")->getResult();
            if (count($Countseller) == 0) {
                $data = [
                    'p_id' => $p_id,
                    's_name' => $s_name,
                    'email' => $email,
                    'contact' => $contact,
                    'alt_c_no' => $alt_c_no,
                    'remark' => $remark,
                ];
                $this->db->table('seller')->update($data, ['s_id' => $s_id]);
                $this->session->setFlashdata('msg', 'Buyer details updated successfully.');
            } else {
                $this->session->setFlashdata('msg', 'Buyer name already exists.');
            }
    
            return redirect()->to('admin/seller');
        } else {
            return redirect()->to('admin/'); 
        }
}
	function deleteseller()
	{
		$s_id = $this->request->getPost('user_id');
		$this->db->table('seller')->delete(array('s_id' => $s_id));
		return redirect()->to('admin/seller');
	}
	 public function statusseller()
	{
		$s_id = $this->request->getPost('s_id');
		$s_status = $this->request->getPost('s_status');
		$data = [
			'status'  => $s_status
		];
		$this->db->table('seller')->update($data, array('s_id' => $s_id));
		return redirect()->to('Admin/seller');
	}
public function expense()
{
    if ($this->session->get('user_id')) {
        $user_id = $this->session->get('user_id');
        $perPage = 10;
        $page = $this->request->getVar('page') ?? 1;
        $offset = ($page - 1) * $perPage;

        // Get date filters
        $from_date = $this->request->getVar('from_date');
        $to_date = $this->request->getVar('to_date');
        $payment_type = $this->request->getVar('payment_type');

        // Default to the current month if no dates are provided
        if (empty($from_date) || empty($to_date)) {
            $from_date = date('Y-m-01'); // First day of the current month
            $to_date = date('Y-m-t');    // Last day of the current month
        }

        $data = $this->loadCommonData($user_id);
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        $data['Allpaymenttype'] = $this->AdminModel->GetAllpaymrentType1();

        // Check if filtering is applied
        if ($this->request->getVar('from_date') && $this->request->getVar('to_date')) {
            // Skip pagination when filters are applied
            $data['Allexpense'] = $this->AdminModel->GetAllexpensedata(null, null, $from_date, $to_date,$payment_type);
            $data['pager'] = null; // No need for pagination
        } else {
            // Use pagination
            $data['Allexpense'] = $this->AdminModel->GetAllexpensedata($perPage, $offset, $from_date, $to_date,$payment_type);
            $total = $this->AdminModel->countAllexpense($from_date, $to_date);
            $pager = \Config\Services::pager();
            $data['pager'] = $pager->makeLinks($page, $perPage, $total, 'default_full');
        }

        return view('admin/expense_vw', $data);
    } else {
        return redirect()->to('admin/');
    }
}
public function export_expense()
{
    if ($this->session->get('user_id')) {
        $from_date = $this->request->getVar('from_date');
        $to_date = $this->request->getVar('to_date');

        // Default to the current month if no dates are provided
        if (empty($from_date) || empty($to_date)) {
            $from_date = date('Y-m-01'); // First day of the current month
            $to_date = date('Y-m-t');    // Last day of the current month
        }

        // Fetch all expenses within the date range
        $expenses = $this->AdminModel->GetAllexpensedata(null, null, $from_date, $to_date);

        // Load PhpSpreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set the header row
        $sheet->setCellValue('A1', 'Sl No.');
        $sheet->setCellValue('B1', 'Date');
        $sheet->setCellValue('C1', 'Payment To');
        $sheet->setCellValue('D1', 'Payment Type');
        $sheet->setCellValue('E1', 'Amount');
        $sheet->setCellValue('F1', 'Payment Mood');
        $sheet->setCellValue('G1', 'Remark');

        // Fill data
        $row = 2;
        $i = 1;
        $totalAmount = 0; // Initialize total amount
        foreach ($expenses as $expense) {
            $totalAmount += $expense->amount;

            $sheet->setCellValue('A' . $row, $i++);
            $sheet->setCellValue('B' . $row, date('d-m-Y', strtotime($expense->date)));
            $sheet->setCellValue('C' . $row, $expense->payment_to);
            $sheet->setCellValue('D' . $row, $expense->type_name);
            $sheet->setCellValue('E' . $row, number_format($expense->amount, 2));

            // Convert payment mood (1 = Online, 2 = Offline)
            $paymentMood = $expense->payment_mood == 1 ? 'Online' : ($expense->payment_mood == 2 ? 'Offline' : '');
            $sheet->setCellValue('F' . $row, $paymentMood);

            $sheet->setCellValue('G' . $row, $expense->remark);

            $row++;
        }

        // Add a row for the total amount
        $sheet->setCellValue('D' . $row, 'Total Amount:');
        $sheet->setCellValue('E' . $row, number_format($totalAmount, 2));

        // Set headers for Excel download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="expenses.xlsx"');
        header('Cache-Control: max-age=0');

        // Output the Excel file
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
        exit;
    } else {
        return redirect()->to('admin/');
    }
}


	public function addexpence()
{
    if ($this->session->get('user_id')) {
        $user_id = $this->session->get('user_id');
        $date = $this->request->getPost('date');
        $payment_to = $this->request->getPost('payment_to');
        $payment_type = $this->request->getPost('payment_type');
        $amount = $this->request->getPost('amount');
        $payment_mood = $this->request->getPost('payment_mood');
        $remark = $this->request->getPost('remark');
        
        // Prepare data for insertion
        $data = [
            'date' => $date,
            'payment_to' => $payment_to,
            'payment_typeid' => $payment_type,
            'amount' => $amount,
            'payment_mood' => $payment_mood,
            'remark' => $remark,
            'user_id' =>$user_id
        ];
        
        $this->AdminModel->addexpense($data);
        return redirect()->to('admin/expense');
    } else {
        return redirect()->to('admin/');
    }
}

    public function editexpense()
{
    if ($this->session->get('user_id')) {
        $s_id = $this->request->getPost('s_id');
        $date = $this->request->getPost('date');
        $payment_to = $this->request->getPost('payment_to');
        $payment_type = $this->request->getPost('payment_type');
        $amount = $this->request->getPost('amount');
        $payment_mood = $this->request->getPost('payment_mood');
        $remark = $this->request->getPost('remark');
        if (!$date || !$payment_to || !$payment_type || !$amount || !$payment_mood) {
            $this->session->setFlashdata('msg', 'Please fill in all the fields.');
            return redirect()->back();
        }
        $duplicateCheck = $this->db->query("SELECT * FROM expenses WHERE payment_to='$payment_to' AND e_id != '$s_id'")->getResult();
        if (count($duplicateCheck) == 0) {
            $data = [
                'date' => $date,
                'payment_to' => $payment_to,
                'payment_typeid' => $payment_type,
                'amount' => $amount,
                'payment_mood' => $payment_mood,
                'remark' => $remark,
            ];
            $this->db->table('expenses')->update($data, ['e_id' => $s_id]);
            $this->session->setFlashdata('msg', 'Expense details updated successfully.');
        } else {
            $this->session->setFlashdata('msg', 'The payment recipient already exists.');
        }
        return redirect()->to('admin/expense');
    } else {
        return redirect()->to('admin/');
    }
}

	function deleteexpense()
	{
		$s_id = $this->request->getPost('user_id');
		$this->db->table('expenses')->delete(array('e_id' => $s_id));
		return redirect()->to('admin/expense');
	}
	 public function statusexpense()
	{
		$s_id = $this->request->getPost('s_id');
		$s_status = $this->request->getPost('s_status');
		$data = [
			'status'  => $s_status
		];
		$this->db->table('expenses')->update($data, array('e_id' => $s_id));
		return redirect()->to('Admin/expense');
	}
public function seller_payment()
{
    // Check if user is logged in
    if (!$this->session->get('user_id')) {
        return redirect()->to('admin/');
    }

    $user_id = $this->session->get('user_id');

    // Load common data
    $data = $this->loadCommonData($user_id);
    $data['Allseller'] = $this->AdminModel->GetAllsellerdata1();
    $data['Allproject'] = $this->AdminModel->GetAllprojectdata1();

    // Filters
    $from_date = $this->request->getVar('from_date');
    $to_date = $this->request->getVar('to_date');
    $seller_id = $this->request->getVar('seller_id');
    $pro_id = $this->request->getVar('p_id');
    $payment_mood = $this->request->getVar('payment_mood');

    // Default to current month if no dates provided
    if (empty($from_date) || empty($to_date)) {
        $from_date = date('Y-m-01');
        $to_date = date('Y-m-t');
    }

    // Pagination setup
    $perPage = 100;
    $page = (int) ($this->request->getVar('page') ?? 1);
    $offset = ($page - 1) * $perPage;

    // Determine if filtering is applied
    $isFiltered = !empty($this->request->getVar('from_date')) ||
                  !empty($this->request->getVar('to_date')) ||
                  !empty($this->request->getVar('seller_id')) ||
                  !empty($this->request->getVar('p_id')) ||
                  !empty($this->request->getVar('payment_mood'));

    // Fetch filtered data
    if ($isFiltered) {
        // No pagination when filters are applied
        $data['AllsellerPayment'] = $this->AdminModel->GetAllsellerPaymentdataFiltered(
            null, null, $from_date, $to_date, $seller_id, $pro_id, $payment_mood
        );
        $data['pager'] = null;
    } else {
        // Apply pagination
        $data['AllsellerPayment'] = $this->AdminModel->GetAllsellerPaymentdataFiltered(
            $perPage, $offset, $from_date, $to_date, $seller_id, $pro_id, $payment_mood
        );

        $total = $this->AdminModel->countAllsellerPaymentFiltered($from_date, $to_date);
        $pager = \Config\Services::pager();
        $data['pager'] = $pager->makeLinks($page, $perPage, $total, 'default_full');
    }

    // Pass filters to view for UI retention
    $data['from_date'] = $from_date;
    $data['to_date'] = $to_date;
    $data['seller_id'] = $seller_id;
    $data['pro_id'] = $pro_id;
    $data['payment_mood'] = $payment_mood;

    return view('admin/seller_payment_vw', $data);
}



public function export_seller_payment()
{
    $from_date = $this->request->getVar('from_date') ?? date('Y-m-01'); // Default to first day of current month
    $to_date = $this->request->getVar('to_date') ?? date('Y-m-t');       // Default to last day of current month

    // Fetch filtered data
    $sellerPayments = $this->AdminModel->GetAllsellerPaymentdataFiltered1(0, 0, $from_date, $to_date); // No pagination
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set header
    $sheet->setCellValue('A1', 'SlNo.');
    $sheet->setCellValue('B1', 'Date');
    $sheet->setCellValue('C1', 'Seller Name');
    $sheet->setCellValue('D1', 'Project Name');
    $sheet->setCellValue('E1', 'sqft');
    $sheet->setCellValue('F1', 'sqft Amount');
    $sheet->setCellValue('G1', 'Total Amount');
    $sheet->setCellValue('H1', 'Payment Mood');
    $sheet->setCellValue('I1', 'Remark');

    // Populate data
    $row = 2;
    $i = 1;
    $totalAmount = 0;
    foreach ($sellerPayments as $payment) {
        $totalAmount += $payment->amount;

        $sheet->setCellValue('A' . $row, $i++);
        $sheet->setCellValue('B' . $row, date('d-m-Y', strtotime($payment->date)));
        $sheet->setCellValue('C' . $row, $payment->s_name);
        $sheet->setCellValue('D' . $row, $payment->pro_name);
        $sheet->setCellValue('E' . $row, number_format($payment->sqft, 2));
        $sheet->setCellValue('F' . $row, number_format($payment->sqft_amount, 2));
        $sheet->setCellValue('G' . $row, number_format($payment->amount, 2));
        $sheet->setCellValue('H' . $row, $payment->payment_mood == 1 ? 'Received' : 'Refund');
        $sheet->setCellValue('I' . $row, $payment->remark);
        $row++;
    }

    // Add total amount row
    $sheet->setCellValue('C' . $row, 'Total Amount:');
    $sheet->setCellValue('D' . $row, number_format($totalAmount, 2));

    // Set the headers for download
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Seller_Payments.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save('php://output');
    exit;
}

	
	public function addseller_payment()
{
    if (!$this->session->get('user_id')) {
        return redirect()->to('admin/');
    }

    $user_id = $this->session->get('user_id');

    // Collect form data safely
    $date = $this->request->getPost('date');
    $seller_id = $this->request->getPost('seller_id');
    $p_id = $this->request->getPost('p_id');
    $sqft = $this->request->getPost('sqft');
    $sqft_amount = $this->request->getPost('sqft_amount');
    $amount = $this->request->getPost('amount');
    $payment_mood = $this->request->getPost('payment_mood');
    $received_amount = $this->request->getPost('received_amount');
    $remark = $this->request->getPost('remark');

    // Optional validation (recommended)
    if (empty($seller_id) || empty($p_id) || empty($amount)) {
        return redirect()->back()->with('error', 'Please fill all required fields.');
    }

    // Prepare data for insertion
    $data = [
        'date' => $date,
        'seller_id' => $seller_id,
        'p_id' => $p_id,
        'sqft' => $sqft,
        'sqft_amount' => $sqft_amount,
        'amount' => $amount,
        'payment_mood' => $payment_mood,
        'received_amount' => $received_amount,
        'remark' => $remark,
        'created_by' => $user_id,
        'created_at' => date('Y-m-d H:i:s')
    ];

    // Save data to database
    $this->AdminModel->addseller_payment($data);

    // Redirect with success message
    return redirect()->to('admin/seller_payment')->with('success', 'Seller payment added successfully.');
}
public function getsellerPayment($id)
{
    $db = \Config\Database::connect();
    $data = $db->table('seller_payment_details')->where('id', $id)->get()->getRow();
    return $this->response->setJSON($data);
}

public function updatesellerPayment()
{
    $db = \Config\Database::connect();

    $id = $this->request->getPost('id');

    if (!$id) {
        return $this->response->setJSON(["status" => "error", "message" => "Missing ID"]);
    }

    $update = [
        'amount'        => $this->request->getPost('amount'),
        'payment_mode'  => $this->request->getPost('payment_mode'),
        'payment_ref'   => $this->request->getPost('payment_ref'),
    ];

    $db->table('seller_payment_details')
       ->where('id', $id)
       ->update($update);

    return "success";
}


public function deletesellerPayment($id)
{
    $db = \Config\Database::connect();
    $db->table('seller_payment_details')->where('id', $id)->delete();

    return "success";
}

public function addPaymentDetail()
{
    $seller_payment_id = $this->request->getPost('seller_payment_id');
    $payment_mood = $this->request->getPost('payment_mood');
        $date = $this->request->getPost('date');

    $amount = $this->request->getPost('amount');
    $payment_mode = $this->request->getPost('payment_mode');
    $payment_ref = $this->request->getPost('payment_ref');

    $this->db->table('seller_payment_details')->insert([
        'seller_payment_id' => $seller_payment_id,
        'date' => $date,
        'payment_mood' => $payment_mood,
        'amount' => $amount,
        'payment_mode' => $payment_mode,
        'payment_ref' => $payment_ref,
    ]);

    // Check total paid
    $main = $this->db->table('seller_payments')->where('id', $seller_payment_id)->get()->getRow();
    $received = $this->db->query("SELECT SUM(amount) as total FROM seller_payment_details WHERE seller_payment_id = ? AND payment_mood = 1", [$seller_payment_id])->getRow()->total ?? 0;
    $refund = $this->db->query("SELECT SUM(amount) as total FROM seller_payment_details WHERE seller_payment_id = ? AND payment_mood = 2", [$seller_payment_id])->getRow()->total ?? 0;


    $remaining = $main->amount - $received + $refund;

    if ($remaining <= 0) {
        $this->db->table('seller_payments')->where('id', $seller_payment_id)->update(['status' => 'Completed']);
    }

    return redirect()->back()->with('success', 'Payment updated successfully.');
}
public function getPayment($id)
{
    $db = \Config\Database::connect();
    $data = $db->table('buyer_payment_details ')->where('id', $id)->get()->getRow();
    return $this->response->setJSON($data);
}

public function updatePayment()
{
    $db = \Config\Database::connect();

    $id = $this->request->getPost('id');

    $update = [
        'amount'        => $this->request->getPost('amount'),
        'payment_mode'  => $this->request->getPost('payment_mode'),
        'payment_ref'   => $this->request->getPost('payment_ref'),
    ];

    $db->table('buyer_payment_details ')->where('id', $id)->update($update);

    return "success";
}

public function deletePayment($id)
{
    $db = \Config\Database::connect();
    $db->table('buyer_payment_details ')->where('id', $id)->delete();

    return "success";
}

public function addBuyerPaymentDetail()
{
    $buyer_payment_id = $this->request->getPost('buyer_payment_id');
    $payment_mood = $this->request->getPost('payment_mood'); // 1 = Received, 2 = Refund
    $amount = $this->request->getPost('amount');
      $payment_mode = $this->request->getPost('payment_mode');
    $payment_ref = $this->request->getPost('payment_ref');

    $db = \Config\Database::connect();

    // Get main payment record
    $buyerPayment = $db->table('buyer_payments ')->where('id', $buyer_payment_id)->get()->getRow();

    if (!$buyerPayment) {
        return redirect()->back()->with('error', 'Payment record not found.');
    }

    // Prevent updates if Closed
    if ($buyerPayment->status == 'Closed') {
        return redirect()->back()->with('error', 'This payment is closed. No more entries allowed.');
    }

    // Insert detail
    $db->table('buyer_payment_details')->insert([
        'buyer_payment_id' => $buyer_payment_id,
        'payment_mood' => $payment_mood,
        'amount' => $amount,
         'payment_mode' => $payment_mode,
        'payment_ref' => $payment_ref,
        'created_at' => date('Y-m-d H:i:s')
    ]);

    // Recalculate totals
    $details = $db->table('buyer_payment_details')
        ->where('buyer_payment_id', $buyer_payment_id)
        ->get()
        ->getResult();

    $totalReceived = 0;
    $totalRefund = 0;
    foreach ($details as $d) {
        if ($d->payment_mood == 1) {
            $totalReceived += $d->amount;
        } elseif ($d->payment_mood == 2) {
            $totalRefund += $d->amount;
        }
    }

    $remaining = $buyerPayment->amount - $totalReceived + $totalRefund;

    // Update status
    $status = 'Pending';
    if ($payment_mood == 2) {
        $status = 'Closed'; // Refund closes it permanently
    } elseif ($remaining <= 0) {
        $status = 'Completed';
    }

    $db->table('buyer_payments')
        ->where('id', $buyer_payment_id)
        ->update(['status' => $status]);

    return redirect()->back()->with('success', 'Payment updated successfully!');
}

public function closeSellerPayment()
{
    $seller_payment_id = $this->request->getPost('seller_payment_id');
    $this->db->table('seller_payments')->where('id', $seller_payment_id)->update(['status' => 'Closed']);
    return redirect()->back()->with('success', 'Payment closed successfully.');
}

    public function editsellerPayment()
    {
        if ($this->session->get('user_id')) {
            $s_id = $this->request->getPost('s_id');
            $date = $this->request->getPost('date');
            $seller_id = $this->request->getPost('seller_id');
            $p_id = $this->request->getPost('p_id');
            $amount = $this->request->getPost('amount1');
            $sqft = $this->request->getPost('sqft1');
            $sqft_amount = $this->request->getPost('sqft_amount1');
            $payment_mood = $this->request->getPost('payment_mood');
            $remark = $this->request->getPost('remark');
            if (!$date || !$seller_id || !$p_id || !$amount || !$payment_mood) {
                $this->session->setFlashdata('msg', 'Please fill in all the required fields.');
                return redirect()->back();
            }
            $data = [
                'date' => $date,
                'seller_id' => $seller_id,
                'p_id' => $p_id,
                'amount' => $amount,
                        'sqft' => $sqft,
        'sqft_amount' => $sqft_amount,
                'payment_mood' => $payment_mood,
                'remark' => $remark,
            ];
            $this->db->table('seller_payments')->update($data, ['id' => $s_id]);
            $this->session->setFlashdata('msg', 'Buyer payment details updated successfully.');
            return redirect()->to('admin/seller_payment');
        } else {
            return redirect()->to('admin/');
        }
}

	function deleteseller_payment()
	{
		$s_id = $this->request->getPost('user_id');
		$this->db->table('seller_payments')->delete(array('id' => $s_id));
		return redirect()->to('admin/seller_payment');
	}
public function buyer_payment()
{
    if ($this->session->get('user_id')) {
        $user_id = $this->session->get('user_id');
        $perPage = 100;
        $page = $this->request->getVar('page') ?? 1;
        $offset = ($page - 1) * $perPage;

        // Get date filters
        $from_date = $this->request->getVar('from_date');
        $to_date = $this->request->getVar('to_date');
        $buyer_id = $this->request->getVar('buyer_id');
        $p_id = $this->request->getVar('p_id');
        // Default to the current month if no dates are provided
        if (empty($from_date) || empty($to_date)) {
            $from_date = date('Y-m-01'); // First day of the current month
            $to_date = date('Y-m-t');    // Last day of the current month
        }

        $data = $this->loadCommonData($user_id);
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        $data['Allbuyer'] = $this->AdminModel->GetAllbuyerdata1();
	    $data['Allproject'] = $this->AdminModel->GetAllprojectdata1();
        // Check if filtering is applied
        if ($this->request->getVar('from_date') && $this->request->getVar('to_date')) {
            // Skip pagination when filters are applied
            $data['AllbuyerPayment'] = $this->AdminModel->GetAllbuyerPaymentdata(null, null, $from_date, $to_date,$buyer_id,$p_id);
            $data['pager'] = null; // No need for pagination
        } else {
            // Use pagination
            $data['AllbuyerPayment'] = $this->AdminModel->GetAllbuyerPaymentdata($perPage, $offset, $from_date, $to_date,$buyer_id,$p_id);
            $total = $this->AdminModel->countAllbuyerPayment($from_date, $to_date);
            $pager = \Config\Services::pager();
            $data['pager'] = $pager->makeLinks($page, $perPage, $total, 'default_full');
        }

        return view('admin/buyer_payment_vw', $data);
    } else {
        return redirect()->to('admin/');
    }
}


public function export_buyer_payment()
{
    $from_date = $this->request->getVar('from_date');
    $to_date = $this->request->getVar('to_date');

    // Fetch filtered data
    $buyerPayments = $this->AdminModel->GetAllbuyerPaymentdata(null, null, $from_date, $to_date);

    // Load PhpSpreadsheet
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set header row
    $sheet->setCellValue('A1', 'Sl No');
    $sheet->setCellValue('B1', 'Date');
    $sheet->setCellValue('C1', 'Buyer Name');
    $sheet->setCellValue('D1', 'Project Name');
    $sheet->setCellValue('E1', 'Amount');
    $sheet->setCellValue('F1', 'Payment Mood');
    $sheet->setCellValue('G1', 'Remark');

    // Populate data
    $row = 2;
    $totalAmount = 0;
    $sl_no = 1;
    foreach ($buyerPayments as $payment) {
                $totalAmount += $payment->amount;

        $sheet->setCellValue("A$row", $sl_no++);
        $sheet->setCellValue("B$row", date('d-m-Y', strtotime($payment->date)));
        $sheet->setCellValue("C$row", $payment->buyer_name);
        $sheet->setCellValue("D$row", $payment->pro_name);
        $sheet->setCellValue("E$row", $payment->amount);
        $sheet->setCellValue("F$row", $payment->payment_mood == 1 ? 'Cash' : 'Check');
        $sheet->setCellValue("G$row", $payment->remark);
        $row++;
    }
    // Add total amount row
    $sheet->setCellValue('C' . $row, 'Total Amount:');
    $sheet->setCellValue('D' . $row, number_format($totalAmount, 2));
    // Set headers for download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="buyer_payments.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

	public function addbuyer_payment()
{
    if ($this->session->get('user_id')) {
        $user_id = $this->session->get('user_id');
        $date = $this->request->getPost('date');
        $p_id = $this->request->getPost('p_id');
        $buyer_id = $this->request->getPost('buyer_id');
        $sqft = $this->request->getPost('sqft');
        $sqft_amount = $this->request->getPost('sqft_amount');
        $amount = $this->request->getPost('amount');
        $payment_mood = $this->request->getPost('payment_mood');
        $remark = $this->request->getPost('remark');
        
        // Check details (only collected if payment mood is "Check")
        $check_number = $this->request->getPost('check_number');
        $check_date = $this->request->getPost('check_date');
        $bank_name = $this->request->getPost('bank_name');

        // Prepare data for insertion
        $data = [
            'date' => $date,
            'byer_id' => $buyer_id,
            'p_id' => $p_id,
            'sqft' => $sqft,
            'sqft_amount' => $sqft_amount,
            'amount' => $amount,
            'payment_mood' => $payment_mood,
            'remark' => $remark,
        ];

        // Add check details if payment mood is "Check"
        if ($payment_mood == '2') { // "2" represents "Check"
            $data['check_number'] = $check_number;
            $data['check_date'] = $check_date;
            $data['bank_name'] = $bank_name;
        }

        // Insert data into the database
        $this->AdminModel->addbuyer_payment($data);

        // Redirect after successful insertion
        return redirect()->to('admin/buyer_payment');
    } else {
        return redirect()->to('admin/');
    }
}

public function editbuyerPayment()
{
    if ($this->session->get('user_id')) {
        $s_id = $this->request->getPost('s_id');
        $date = $this->request->getPost('date');
        $buyer_id = $this->request->getPost('buyer_id');
        $amount = $this->request->getPost('amount1');
        $payment_mood = $this->request->getPost('payment_mood');
        $remark = $this->request->getPost('remark');
 $sqft = $this->request->getPost('sqft1');
    $sqft_amount = $this->request->getPost('sqft_amount1');
        // Check fields for "Check" payment mode
        $check_number = $this->request->getPost('check_number');
        $check_date = $this->request->getPost('check_date');
        $bank_name = $this->request->getPost('bank_name');

        // Validate required fields
        if (!$date || !$buyer_id || !$amount || !$payment_mood) {
            $this->session->setFlashdata('msg', 'Please fill in all the required fields.');
            return redirect()->back();
        }

        // Prepare data for update
        $data = [
            'date' => $date,
            'byer_id' => $buyer_id,
            'amount' => $amount,
            'payment_mood' => $payment_mood,
            'sqft' => $sqft,
            'sqft_amount' => $sqft_amount,
            'remark' => $remark,
        ];

        // Include check details if payment mood is "Check"
        if ($payment_mood == 2) { // Assuming 2 represents "Check"
            if (!$check_number || !$check_date || !$bank_name) {
                $this->session->setFlashdata('msg', 'Please fill in all check details.');
                return redirect()->back();
            }

            $data['check_number'] = $check_number;
            $data['check_date'] = $check_date;
            $data['bank_name'] = $bank_name;
        }

        // Update the database
        $this->db->table('buyer_payments')->update($data, ['id' => $s_id]);

        $this->session->setFlashdata('msg', 'Buyer payment details updated successfully.');
        return redirect()->to('admin/buyer_payment'); // Redirect to the appropriate page
    } else {
        return redirect()->to('admin/');
    }
}
function deletebuyer_payment()
	{
		$s_id = $this->request->getPost('user_id');
		$this->db->table('buyer_payments')->delete(array('id' => $s_id));
		return redirect()->to('admin/buyer_payment');
	}
	function report()
	{

		if ($this->session->get('user_id')) {
			$user_id = $this->session->get('user_id');
			$data = $this->loadCommonData($user_id);
			return view('admin/report_vw', $data);
		} else {
			return redirect()->to('admin/');
		}
	}
	  function expense_master()
	{
		if ($this->session->get('user_id')) {
			$user_id = $this->session->get('user_id');
		    $perPage = 10;
            $page = $this->request->getVar('page') ?? 1;
            $offset = ($page - 1) * $perPage;
			$data = $this->loadCommonData($user_id);
            $data['Allpaymenttype'] = $this->AdminModel->GetAllpaymrentType();
            $total = $this->AdminModel->countAllProject();
            $pager = \Config\Services::pager();
            $data['pager'] = $pager->makeLinks($page, $perPage, $total, 'default_full');
			return view('admin/expense_master_vw', $data);
		} else {
			return redirect()->to('admin/');
		}
	}
	function addexpense_master()
	{
		if ($this->session->get('user_id')) {
			$user_id = $this->session->get('user_id');
			$e_name = $this->request->getPost('e_name');
			$address = $this->request->getPost('address');
			
			$data = [
				'type_name' => $e_name,
				'status' =>1
			];

			$this->AdminModel->AddexpenceMaster($data);
			return redirect()->to('admin/expense_master');
		} else {
			return redirect()->to('admin/');
		}
	}
	function editexpense_master()
	{
		if ($this->session->get('user_id')) {
			$pro_id = $this->request->getPost('pro_id');
			$pro_name = $this->request->getPost('e_name');
			$Countproject = $this->db->query("SELECT * FROM expense_paymenttype   where type_name='$pro_name' and paymenttype_id!='$pro_id' ")->getResult();
// print_r($Countstate);exit;
			if (count($Countproject) == 0) {
				$data = [
					'type_name' => $pro_name,
				];
		$this->db->table('expense_paymenttype')->update($data, array('paymenttype_id' => $pro_id));
			} else {
				$this->session->setFlashdata('msg', 'Project Already  exist.');
				$this->session->setFlashdata('uid', $i_id);
			}
			return redirect()->to('admin/expense_master');
		} else {
			return redirect()->to('admin/');
		}
	}
	function deleteexpense_master()
	{
		$pro_id = $this->request->getPost('user_id');
		$this->db->table('expense_paymenttype ')->delete(array('paymenttype_id' => $pro_id));
		return redirect()->to('admin/expense_master');
	}
	 public function statusexpense_master()
	{
		$pro_id = $this->request->getPost('pro_id');
		$pro_status = $this->request->getPost('pro_status');
		$data = [
			'status'  => $pro_status
		];
		$this->db->table('expense_paymenttype ')->update($data, array('paymenttype_id' => $pro_id));
		return redirect()->to('Admin/expense_master');
	}
function print_invoice($pay_id = null) {
    $single_pay_dtls = $this->AdminModel->singlepayment($pay_id);
    // echo "<pre>";
    // print_r($single_pay_dtls);exit;
    if (!$single_pay_dtls) {
        echo "<p>No payment details found.</p>";
        return;
    }
    
    $totalAmount = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Payment Invoice</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f9f9f9;">

    <div class="printable-content" style="max-width: 900px; margin: auto; padding: 20px; border: 1px solid #333; background: #fff; border-radius: 10px;">
        
        <!-- Company Details -->
        <div style="text-align: center;">
            <h2 style="margin: 0;">MAA JHADKHANDI ESTCON</h2>
            <p style="margin: 5px 0;"></p>
        </div>

        <hr style="border: 1px solid #ddd;">

        <!-- Invoice Details -->
        <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr style="background-color: #f4f4f4;">
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">SlNo.</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Date</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Seller Name</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Project Name</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">sqft</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">sqft Amount</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: right;">Total Amount</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Payment Mode</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Remark</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i = 1;
                foreach ($single_pay_dtls as $so): 
                    $totalAmount += $so->amount;
                ?>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 10px;"><?= $i++; ?></td>
                        <td style="border: 1px solid #ddd; padding: 10px;"><?= date('d-m-Y', strtotime($so->date)); ?></td>
                        <td style="border: 1px solid #ddd; padding: 10px;"><?= $so->s_name; ?></td>
                        <td style="border: 1px solid #ddd; padding: 10px;"><?= $so->pro_name; ?></td>
                        <td style="border: 1px solid #ddd; padding: 10px; text-align: right;"><?= number_format($so->sqft, 2); ?></td>
                        <td style="border: 1px solid #ddd; padding: 10px; text-align: right;"><?= number_format($so->sqft_amount, 2); ?></td>
                        <td style="border: 1px solid #ddd; padding: 10px; text-align: right;"><?= number_format($so->amount, 2); ?></td>
                        <td style="border: 1px solid #ddd; padding: 10px; text-align: center;">
                            <?= $so->payment_mood == 1 ? 'Received' : 'Refund'; ?>
                        </td>
                        <td style="border: 1px solid #ddd; padding: 10px;"><?= $so->remark; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <hr style="border: 1px solid #ddd;">

        <!-- Total Summary -->
        <div style="text-align: right; margin-top: 10px;">
            <h3>Total Amount: <strong><?= number_format($totalAmount, 2) ?></strong></h3>
        </div>

        <hr style="border: 1px solid #ddd;">

        <!-- Footer -->
        <div style="text-align: center; margin-top: 10px;">
            <p>Thank you for your business!</p>
        </div>

    </div>

    <style>
        /* CSS styles for print */
        @media print {
            body * {
                visibility: hidden;
            }
            .printable-content, .printable-content * {
                visibility: visible;
            }
            .printable-content {
                position: absolute;
                left: 0;
                top: 0;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>

</body>
</html>
<?php
}

}