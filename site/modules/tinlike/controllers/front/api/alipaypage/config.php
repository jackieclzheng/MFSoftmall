<?php
$config = array (	
		//应用ID,您的APPID。
		'app_id' => "2016122804682929",

		//商户私钥
		'merchant_private_key' => "MIIEowIBAAKCAQEAvWtkebfSJnn2dDowImV8Tabk567GMRZiBQi2DM/qWQ6r4QurUky0cVSFZvJGmxPNudsbHYhkMb9IZDtJQ6jpOEys06fLZlcY27DmxFS+j4xWl6fdD8xs/Di6wULVq8FDDEzihJ28TfhfXJmOF++ypeR2lLC2apraClhI2N4ZMKBgkV116zL8d/k2z9J9J+J4Z4Hm1jBgzwdIV3Y5fqIqxE5thSXlgVS45yVEtDESUZAuGyeAY0cgAGORnBO1XMpDRhmXBkEjplRoxP0pC5jbNNth5dSOyVCwOKgMkL2hChY6NGhwFyNuchPCtXCN6pfSa57xwhV5hSqgrdJ1W8NIhQIDAQABAoIBAGHgRCLA4U4QZ1DXYFflqL1XJ6Cvpqlmr296eNdV9/ncouO+a+Ay0mpdCjGPrvwi14LZvMEd4OfztyxTlh/n/9qfhA45/df72VRrrFJ2l6EFGxlyG8A2GXqataV3K4F8c3C/qaxs9Qg09tGaZtnneaBO1Rcv2JJtQY1m4P1uhgWhdbBpSEe0ZP6EBnEg4L6lucrOTKsCvr/BLh0OSmv5KzPH575hQdaNymfdgr8F99oIKX1a/zvCcziyTR9i+xCoXlt7AWOtnTVkyEQDcfgTz8myS38cA5QwvBP3uUn0MbifNCk97z28+jOP4U0gDmqyLaHoVf2K3k58KL40AjpfyWECgYEA3dQGyLA/cOH7EmNKkHkX6HF/CN7Gg73D8mboeiD6H9PiFiEvSexksCluaHg5LH+c0ol89Esw7Yf2qdi1IbbLUIjRdMGTBJabpdiKy1j/eetxzHLWw/ByfZYAkf3ndHzZ47FmVjtrOzPFxe61SZtWAGS0WlAQCZkO5iw2OiwLHgsCgYEA2plNTCgrBx5r7nB3lN+boPN4cE+29Wu8ykArO+6IW+F2O6T3/z/o1IGpO7GH14wo6fN8AW3kITXrUbTaqE3ayk+/TDBeCvXSitrw1s6Ob0adX50lztZLmVnAHR+lhceW1g4HilFvzzXC+VoLMOAn7wZyqoMCQ2ad0iKQjktXna8CgYEAkIwF86YtYNBQe5Xp06SkuJmkbtJDxzrTwVPfbx2n/y9hZowvNVtt7QDCah7VGrL5LJPcsY+BjXaIe/qzZQmpCIxu+EbfFyFQwUwOfR08NGUAnXnDiqBW6pDhRECQHu7wSJejmNNVN5mv6R94UEOBUfZNM4ByQt7Sv5fVqihjAisCgYBnBg83EEtPHJhTlO/W2xf24ChoDjm1KuScEWgO49miK/1UGOjEhLNPzBgdSQsznBwAPr+30LnOqSHRrUHMRn0SEkmfN8Bqu/ZReOQ+6LSaXxZ2ZJLYC4kvqevwDeUtyqYdFhmZp83hQ34zlKtnio1niotqLzpW17sTuTSVy45sgwKBgCF5NbVDhwNjcFC/0sE44S02ULacUjVCUTZrzhSHwC1XeUCLV/trVyHGPpu7KeZQYe1eJdvMqXsWO6jqL48a7YGmRT5QvXhZUAmONMkuiLV3ZJ5Dn71237IuwPBhQIOEdtKmhbilIq50Crp/Vz6jsNbnwJux4qzXGnD55TKFkUJQ",
		
		//异步通知地址
		'notify_url' => "http://www.liufuwen.cn/alipay/notify_url.php",
		
		//同步跳转
		'return_url' => "http://www.liufuwen.cn/alipay/return_url.php",

		//编码格式
		'charset' => "UTF-8",

		//签名方式
		'sign_type'=>"RSA2",

		//支付宝网关
		'gatewayUrl' => "https://openapi.alipay.com/gateway.do",

		//支付宝公钥,查看地址：https://openhome.alipay.com/platform/keyManage.htm 对应APPID下的支付宝公钥。
		'alipay_public_key' => "MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAvWtkebfSJnn2dDowImV8Tabk567GMRZiBQi2DM/qWQ6r4QurUky0cVSFZvJGmxPNudsbHYhkMb9IZDtJQ6jpOEys06fLZlcY27DmxFS+j4xWl6fdD8xs/Di6wULVq8FDDEzihJ28TfhfXJmOF++ypeR2lLC2apraClhI2N4ZMKBgkV116zL8d/k2z9J9J+J4Z4Hm1jBgzwdIV3Y5fqIqxE5thSXlgVS45yVEtDESUZAuGyeAY0cgAGORnBO1XMpDRhmXBkEjplRoxP0pC5jbNNth5dSOyVCwOKgMkL2hChY6NGhwFyNuchPCtXCN6pfSa57xwhV5hSqgrdJ1W8NIhQIDAQAB",
);