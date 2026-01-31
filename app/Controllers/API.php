<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use CodeIgniter\RESTful\ResourceController;
use App\Models\ApiModal;
class API extends ResourceController
{
    use \CodeIgniter\API\ResponseTrait;
	public function __construct()
	{
		$db = db_connect();
		$this->db = db_connect();
		$this->ApiModal = new ApiModal($db);
		$this->session = session();
		helper(['form', 'url', 'validation']);
	}
    public function index()
        {
            return $this->respond(['message' => 'Hello, World!']);
        }
    
        
    public function Register()
    {
    $user_type=$this->request->getVar('use_type');
    $full_name = $this->request->getVar('name');
    $email = $this->request->getVar('email');
    $contact = $this->request->getVar('contact');
    $password = base64_encode(base64_encode($this->request->getVar('password')));

    if (!empty($email) && !empty($contact)) {
        $CountEmail = $this->db->table('user')
            ->where('email', $email)
            ->where('user_type', $user_type)
            ->countAllResults();

        $CountContact = $this->db->table('user')
            ->where('contact_no', $contact)
            ->where('user_type', $user_type)
            ->countAllResults();

        if ($CountEmail == 0) {
            if ($CountContact == 0) {
                $data = [
                    'full_name' => $full_name,
                    'email' => $email,
                    'contact_no' => $contact,
                    'password' => $password,
                    'status' => 1,
                    'user_type' => $user_type
                ];

                $this->db->table('user')->insert($data);

                $response = [
                    'status' => 200,
                    'error' => false,
                    'messages' => [
                        'responsecode' => "00",
                        'status' => 'Partner Registered Successfully'
                    ]
                ];
            } else {
                $response = [
                    'status' => 400,
                    'error' => true,
                    'messages' => [
                        'responsecode' => "01",
                        'status' => 'Contact Number Already Exists'
                    ]
                ];
            }
        } else {
            $response = [
                'status' => 400,
                'error' => true,
                'messages' => [
                    'responsecode' => "01",
                    'status' => 'Email Already Exists'
                ]
            ];
        }
    } else {
        $response = [
            'status' => 400,
            'error' => true,
            'messages' => [
                'responsecode' => "01",
                'status' => 'Please insert the mandatory fields'
            ]
        ];
    }

    return $this->respond($response);
}




public function login()
{
    // Retrieve contact and password from request
    $contact = $this->request->getVar('contact');
    $password = $this->request->getVar('password');

    // Double base64 encode the password for comparison
    $encodedPassword = base64_encode(base64_encode($password));

    // Use Query Builder for secure database queries to prevent SQL Injection
    $user = $this->db->table('user')
        ->where('contact_no', $contact)
        ->where('password', $encodedPassword)
        ->where('status', 1)
        ->get()
        ->getRow();

    // Check if user exists
    if ($user) {
        // Respond with user data (excluding sensitive fields)
        $response = [
            'status'   => 200,
            'error'    => false,
            'messages' => [
                'responsecode' => "00",
                'status'       => 'Login successful',
                'user'         => [
                    'id'         => $user->id,
                    'full_name'  => $user->full_name,
                    'email'      => $user->email,
                    'contact_no' => $user->contact_no,
                    'user_type'  => $user->user_type
                ]
            ]
        ];
    } else {
        // Respond with invalid login error
        $response = [
            'status'   => 400,
            'error'    => true,
            'messages' => [
                'responsecode' => "01",
                'status'       => 'Invalid contact or password'
            ]
        ];
    }

    // Return the JSON response
    return $this->respond($response);
}

    public function ForgetPassword()
    {
        $num = $this->request->getVar('contact_no');
        
        if (!empty($num)) {
            $Countuser = $this->db->table('user')
                ->where('contact_no', $num)
                ->where('status', 1)
                ->get()
                ->getResult();
    
            if (count($Countuser) > 0) {
                $otp = 123456;  // You might want to generate a random OTP here instead of a static one
                
                // Prepare data for response
                $data = [
                    'contact_otp' => $num,
                    'login_otp' => $otp,
                ];
    
                $response = [
                    'status' => 200,
                    'error' => false,
                    'messages' => [
                        'responsecode' => "00",
                        'status' => $data
                    ]
                ];
            } else {
                // No user found with the provided contact number
                $response = [
                    'status' => 400,
                    'error' => true,
                    'messages' => [
                        'responsecode' => "01",
                        'status' => 'Contact number is not registered'
                    ]
                ];
            }
        } else {
            // Contact number is missing in the request
            $response = [
                'status' => 400,
                'error' => true,
                'messages' => [
                    'responsecode' => "01",
                    'status' => 'Please provide a contact number'
                ]
            ];
        }
    
        return $this->respond($response);
}
    public function UpdatePassword()
	{
                                             
                          $contact_no = $this->request->getVar('contact_no');
                          $password = $this->request->getVar('Password');
                          $password = base64_encode(base64_encode($password)); 
                         
                          
	       	$Countuser = $this->db->query("SELECT * FROM user  where contact_no='$contact_no' and status='1' ")->getResult();

                     if (count($Countuser) == 1) {
                         $data = [ 'password' => $password ];;
                             
                             
                         $this->db->table('user')->update($data, array('contact_no' => $contact_no));
                         
                         
                         
                          $response = [
                                          'status'   => 200,
                                          'error'    => true,
                                          'messages' => [
                                            'responsecode'=>"00",
                                            'status' => 'Password Update Successfully',
                                          ]
                                  ];
                                  return $this->respond($response);
        

                         }else{
                                  $response = [
                                      'status'   => 400,
                                      'error'    => false,
                                      'messages' => [
                                          'responsecode'=>"01",
                                          'status' => 'User Not Exit'
                                      ]
                                  ];
                                  return $this->respond($response);
                              }
                          
        }
	function profile_view()
	{
	    $vendor_id = $this->request->getVar('user_id');
	    $data['userdtl'] = $this->db->query("SELECT * FROM user  where  id='$vendor_id' ")->getResult();
	    
	    
	    

		 $response = [
                           'status'   => 200,
                           'error'    => true,
                            'messages' => [
                                          'responsecode'=>"01",
                                          'status' => $data,
                                          ]
                        ];
        return $this->respond($response);
		
	}
	function updateprofile()
	{
	    	$id = $this->request->getPost('id');
	        $user_type = $this->request->getPost('user_type');
			$name = $this->request->getPost('name');
			$email = $this->request->getPost('email');
			$contact = $this->request->getPost('contact');
			$username = $this->request->getPost('username');
			$password = base64_encode(base64_encode($this->request->getVar('password')));
			$CountEmail = $this->db->query("SELECT * FROM user  where email='$email' and id!='$id' and user_type='$user_type' ")->getResult();
			$CountContact = $this->db->query("SELECT * FROM user  where contact_no='$contact' and id!='$id' and user_type='$user_type' ")->getResult();
			$CountUsername = $this->db->query("SELECT * FROM user  where user_name='$username' and id!='$id' and user_type='$user_type' ")->getResult();
			if (count($CountEmail) == 0) {
				if (count($CountContact) == 0) {
					if (count($CountUsername) == 0) {
					

							$data = [
								'full_name' => $name,
								'email'  => $email,
								'user_name'  => $username,
								'contact_no'  => $contact,
								'city_id'  => $city,
								'city_id'  => $city,
								'vendor_catagory'  => $category,
								'password'  => $password,
								'status'  => 1,
								'user_type'  => $user_type
							];
						

						$this->AdminModel->updateUser($data, $id);
						 $response = [
                           'status'   => 200,
                           'error'    => true,
                            'messages' => [
                                          'responsecode'=>"01",
                                          'status' => 'Profile Update Successfully'
                                          ]
                                        ];
                        
					} else {
					    
					    $response = [
                           'status'   => 400,
                           'error'    => true,
                            'messages' => [
                                          'responsecode'=>"01",
                                          'status' => 'Username  Already  exist.'
                                          ]
                                        ];
                                        
					}
				} else {
				    
				    $response = [
                           'status'   => 400,
                           'error'    => true,
                            'messages' => [
                                          'responsecode'=>"01",
                                          'status' => 'Contact Number  Already  exist.'
                                          ]
                                        ];

				}
			} else {
			 $response = [
                           'status'   => 400,
                           'error'    => true,
                            'messages' => [
                                          'responsecode'=>"01",
                                          'status' => 'Email  Already  exist.'
                                          ]
                                        ];
			}

        return $this->respond($response);
			
		
	}


 
    public function cms()
    {
    $data['cms']= $this->db->query("SELECT * FROM cms ")->getResult();
    $response = [
                    'status'   => 200,
                    'error'    => true,
                    'messages' => [
                    'responsecode'=>"00",
                    'status' => $data
                        ]
                    ];
         return $this->respond($response);
    }


    
}
