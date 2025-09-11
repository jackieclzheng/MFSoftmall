<?php
class ApiBaseController extends FrontController
{
    protected $api_version = 'v1';
    
    public function __construct()
    {
        $this->ajax = true;
        parent::__construct();
        
        // 设置JSON响应头
        header('Content-Type: application/json');
        
        // 处理跨域
        $this->handleCORS();
        
        // Token认证
        $this->authenticateToken();
    }
    
    protected function handleCORS()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, Authorization');
            exit(0);
        }
    }
    
    protected function authenticateToken()
    {
        $token = $this->getBearerToken();
        if (\!$this->validateToken($token)) {
            $this->returnError('Unauthorized', 401);
        }
    }
    
    protected function getBearerToken()
    {
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
                return $matches[1];
            }
        }
        return null;
    }
    
    protected function validateToken($token)
    {
        // 临时跳过token验证，用于开发阶段
        // 实际项目中需要实现token验证逻辑
        return true;
    }
    
    protected function returnSuccess($data = null, $message = 'Success')
    {
        $response = [
            'status' => 'success',
            'code' => 200,
            'message' => $message,
            'data' => $data,
            'timestamp' => time()
        ];
        
        $this->ajaxDie(Tools::jsonEncode($response));
    }
    
    protected function returnError($message, $code = 400, $errors = null)
    {
        $response = [
            'status' => 'error',
            'code' => $code,
            'message' => $message,
            'timestamp' => time()
        ];
        
        if ($errors) {
            $response['errors'] = $errors;
        }
        
        http_response_code($code);
        $this->ajaxDie(Tools::jsonEncode($response));
    }
}
EOF < /dev/null