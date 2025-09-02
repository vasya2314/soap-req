<?php

namespace GS\Lib\Requests\SOAP;

use GS\Lib\Requests\RequestInterface;
use GuzzleHttp\Exception\GuzzleException;

class SOAPRequest implements RequestInterface
{
    private string $URL;
    private string $login;
    private string $password;
    private bool $is_use_local_wsdl;

    protected static ?self $instance = null;
    protected ?\SoapClient $request = null;
    protected ?object $response = null;

    public function __construct()
    {
        $this->login = $_ENV['WSDL_LOGIN'];
        $this->password = $_ENV['WSDL_PASSWORD'];
        $this->is_use_local_wsdl = $_ENV['WSDL_USE_LOCAL'] == "true";

        $this->is_use_local_wsdl ? $this->URL = LOCAL_WSDL_DIR : $this->URL = $_ENV['SOAP_WSDL_URL'];
    }
    public static function getInstance(): self
    {
        if (is_null(self::$instance)) self::$instance = new self;

        return self::$instance;
    }

    /**
     * @throws \SoapFault
     */
    public static function store(null|array $config = null): self
    {
        $self = self::getInstance();

        if($config == null)
        {
            $config = [
                'trace' => 1,
                'exceptions' => 1,
                'cache_wsdl' => WSDL_CACHE_NONE,
                'login' => $self->login,
                'password' => $self->password,
                'stream_context' => stream_context_create([
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => true,
                        'allow_self_signed' => true
                    ]
                ]),
            ];
        }

        if($self->is_use_local_wsdl) if(!file_exists($self->URL)) $self->downloadWSDL();

        $self->request = new \SoapClient($self->URL, $config);

        return $self;
    }

    /**
     * @throws \SoapFault
     * @throws \Exception
     */
    public function call(string $methodName, array $params = []): self
    {
        if($this->request == null) throw new \Exception("SOAP request object not set");

        $this->response = $this->request->__soapCall($methodName, [$params]);

        return $this;
    }

    public function getResponse(): ?object
    {
        return $this->response;
    }

    public function getResponseAsArray(): ?array
    {
        if (isset($this->response->return))
        {
            if(!$xml = simplexml_load_string($this->response->return))
            {
                $xml = $this->response;
            }

            return json_decode(json_encode($xml), true);
        }

        return [];
    }

    public function getRequest(): ?object
    {
        return $this->request;
    }

    /**
     * @throws GuzzleException
     * @throws \Exception
     */
    private function downloadWSDL(): bool
    {
        $client = new \GuzzleHttp\Client();

        $response = $client->request('GET', $_ENV['SOAP_WSDL_URL'], [
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode($this->login . ':' . $this->password),
            ],
            'verify' => false,
        ]);

        $content = $response->getBody()->getContents();

        if(!$content) throw new \Exception('Could not load WSDL');

        if(!file_put_contents(LOCAL_WSDL_DIR, $content)) return false;

        return true;
    }

}