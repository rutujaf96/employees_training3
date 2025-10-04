<?php namespace App\Controllers;

use App\Models\EmployeeModel;
use CodeIgniter\Controller;

class Employees extends Controller
{
    protected $employeeModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    
    public function index()
{
    $search = $this->request->getGet('search');
    $db = \Config\Database::connect();

    if ($search) {
        $sql = "SELECT * FROM employees 
                WHERE name LIKE ? OR department LIKE ?
                ORDER BY id DESC";
        $query = $db->query($sql, ["%$search%", "%$search%"]);
        $employees = $query->getResultArray();
    } else {
        $sql = "SELECT * FROM employees ORDER BY id DESC";
        $query = $db->query($sql);
        $employees = $query->getResultArray();
    }

    echo view('includes/header');
    echo view('employees/index', ['employees' => $employees, 'search' => $search]);
    echo view('includes/footer');
}


    public function create()
    {
        echo view('includes/header', ['title' => 'Add Employee']);
        echo view('employees/create');
        echo view('includes/footer');
    }

    
    public function store()
    {
        $post = $this->request->getPost();

        
        $rules = $this->employeeModel->validationRules;

        
        if (!$this->validate($rules)) {
            
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        
        $this->employeeModel->insert([
            'name' => esc($post['name']),
            'email' => esc($post['email']),
            'department' => esc($post['department']),
            'date_of_joining' => esc($post['date_of_joining'])
        ]);

        return redirect()->to('/employees')->with('success', 'Employee added successfully');
    }

   
    public function edit($id = null)
    {
        $employee = $this->employeeModel->find($id);
        if (!$employee) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Employee not found");
        }

        echo view('includes/header', ['title' => 'Edit Employee']);
        echo view('employees/edit', ['employee' => $employee]);
        echo view('includes/footer');
    }

    
    public function update($id = null)
    {
        $post = $this->request->getPost();

        
        $rules = $this->employeeModel->validationRules;
        
        foreach ($rules as $field => $rule) {
            $rules[$field] = str_replace('{id}', $id, $rule);
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->employeeModel->update($id, [
            'name' => esc($post['name']),
            'email' => esc($post['email']),
            'department' => esc($post['department']),
            'date_of_joining' => esc($post['date_of_joining'])
        ]);

        return redirect()->to('/employees')->with('success', 'Employee updated successfully');
    }

    
    public function deleteConfirm($id = null)
    {
        $employee = $this->employeeModel->find($id);
        if (!$employee) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Employee not found");
        }

        echo view('includes/header', ['title' => 'Delete Employee']);
        echo view('employees/delete', ['employee' => $employee]);
        echo view('includes/footer');
    }

    
    public function delete($id = null)
    {
        $this->employeeModel->delete($id);
        return redirect()->to('/employees')->with('success', 'Employee deleted successfully');
    }
}
