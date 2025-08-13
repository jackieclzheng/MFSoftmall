<?php
 
include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/AlipayTradePagePayRequest.php');
// require 'aop/AopCertClient.php';
// require 'aop/request/AlipayTradePagePayRequest.php';

class TinlikeValidationModuleFrontController extends ModuleFrontController
{
    protected $static_token;
    
    public function __construct()
    {
        parent::__construct();
        $this->static_token = Tools::getToken(false);
    }

	/**
	 * @see FrontController::postProcess()
	 */
	public function postProcess()
	{
        // 确保在方法开始时就获取 static_token
        if (!isset($this->static_token)) {
            $this->static_token = Tools::getToken(false);
        }
		
		$context = Context::getContext();
		$link = $context->link;

		// if (!$this->context->customer->isLogged()) {
		// 	Tools::redirect('index.php?controller=authentication&back=' . urlencode($this->context->link->getModuleLink($this->module->name, $this->controller_name)));
		// }
		
		$quantity = Tools::getValue('quantity', 1);
		// $productPrice = Tools::getValue('productPrice', 0.0);
		$productId = Tools::getValue('productId');
		// $orderAmount = Tools::getValue('order_amount');
		// $orderAmount = Tools::getValue('orderAmount');
		// $totalPrice = $quantity * $productPrice;
		// $orderAmount = $quantity * $productPrice;
		// $orderAmount = 10;
		$orderNumber = Tools::getValue('orderNumber');

		$productController = new ProductController();
        $product = $productController->getProductInfoById($productId);

		$moduleDir = dirname(__DIR__, 2); 
		// $product = ProductController::getProductInfoById($productId);
		// var_dump("product");
		// var_dump($product);
        // 检查产品信息是否正确获取
        if ($product) {
            $price = $product['price'];
            $formatPrice = round($price, 2);

            // 其他代码处理...
        } else {
            // 处理未找到产品的情况
            $this->errors[] = $this->trans('Product not found.', [], 'Modules.TinlikeWxpay.Shop');
        }

		// $product = ProductController::getProductInfoById($productId);
		// var_dump("product");
		// var_dump($product);
		// $price = $product["price"];
		// $formatPrice = (float)number_format($price, 2);
		// $price = 5000.01;
		// $formatPrice = round($price, 2);
		// var_dump("price");
		// var_dump($price);
		// var_dump("formatPrice");
		// var_dump($formatPrice);
		// die;
		$orderAmount = $quantity * $formatPrice;
		// var_dump($orderAmount);
		// die;

		// var_dump("quantity");
		// var_dump($quantity);
		// var_dump("productPrice");
		// var_dump($productPrice);
		// var_dump("productId");
		// var_dump($productId);
		// var_dump("orderAmount");
		// var_dump($orderAmount);

		// die;

		
		// $orderAmount = Tools::getValue('order_amount');

		// var_dump($orderAmount);
		// die;

		// if ($orderAmount === false) {
		// 	// 处理错误或分配一个默认值
		// 	$orderAmount = '0.01'; // 这里可以设置一个默认值或进行错误处理
		// }

		// var_dump("alipay process");
		$aop = new AopCertClient;
		
		// /** 支付宝网关 **/
		//live环境网关
		// $aop->gatewayUrl = "https://openapi.alipay.com/gateway.do";
		//沙箱环境网关
		$aop->gatewayUrl = "https://openapi-sandbox.dl.alipaydev.com/gateway.do";

		// /** 应用id,如何获取请参考:https://opensupport.alipay.com/support/helpcenter/190/201602493024 **/
		//沐风沙箱环境appid
		// $aop->appId = "9021000131683276";
		//沐风live环境appid
		// $aop->appId = "2021004124650959";
		//智高诚sandbox环境appid
		$aop->appId = "9021000136668066";
		//智高诚live环境appid
		//$aop->appId = "2021004142615678";

		// var_dump($aop->appId);

		// /** 密钥格式为pkcs1,如何获取私钥请参考;https://opensupport.alipay.com/support/helpcenter/207/201602469554  **/
		// 沐风sandbox环境应用私钥
		// $aop->rsaPrivateKey = 'MIIEogIBAAKCAQEAlynnwONKjqYA7jLWBJ18yM7Nv0+Y09Zyj6p/+oBa9GbYum6T+5Belg/ZjjITifX7jRDe9BpIh/IauB1FGki1N0eDLMh7htLbmHYt3Lbccm2rjisaaWOGMwWWjH3+0C3GEn1pvS5FNmPg/98sdTb9p5CpE51K5SpZLVwAVPaUL048DZK9EnXggzdwhPk/Wa4i4/vC9sYWBsIe7tcsDclVJhfa23A3COtoqHCYkLXoTFADBjrgv5j2IoJTzYGsREXDUJiAjqOj1Kbhlc1vkHthCiw3Nyz/TlxeC63iJQZV1vNK12MqW6OnBBv/P4AFlk2qi/guziM146W3QHPcTYnk5wIDAQABAoIBACaTri4+kydmW/RuCsowusiwZjd9g74EC0Z4t6JhIVUf7g1d7OwVQt4++0FbrDrYCLNOa+eV0Y7IDWORLLJxfbW2zVYfb87PfvUgq8GY9RdKv65Pd7UPjg71TR9bhCzykYrkcJiz9zvTL3d9J+Zd+0vJEi0MRjHHpex6fycvqk+L215ZYT7pE3xfjEhK3sF76kwKu7PWFwP5wh0YaXzQnLpRbpliwGlcPLUo6dtOQAMtuTLGtR4HY2R2T/kB0dkCCXPsaoXqIXEh+Y5tnGXjjS3tJYEEPE6LpU/9b3QjGcfgTp+32KOeqMO8LBPA6CcH988DwjEcIkTl6Ap/SAR5wukCgYEA+g2WGB8AqsK5yr94eWvP3tSwnL5DFvE1juUBvFQ28BpR45m9ExxF1QhaIRW9bFjP8pTTCvjx2aDRL02mQTKwTAWM5x/AlHuhm6+K3YvWDXVa+RdiQfoan18715HiVxMGCOQsDFKkMduaeF2flS8YzQybA8S90NiIw0iogv9qrMsCgYEAmsI+nwnM4Q34r5XaDghG35Ld/N6PGye4pM+84EEX62//Uf71V/7CeWJRGvryMDlFX6VnKcgdTRdsiFK00VF5gmf95KyrQzeZrHJD73Dg2iXq1BQpvdpXg0J3tpRjIqywtonqSfUcOlRgCg8+xiaUt25CCr392zF347Dnw9d0YNUCgYBY++C/8LhyDB3F0uFyhDVTHOlEvkhtr6TZlxFJDccHJrahgiJQ3KzVJMW+JFhmaCyILQH1U6XtRldqt/1EEl++jfMYhKoprN1T4+JM+OhRncOkBPhIdlJnCKLpEdc0GWb6Xwh10irwOy/7SYXytvHidmvrqWXLHmN86yxcgbxahQKBgDOeJErhdu99vHu8LJ3PjuwVTWuBRBQXnJOEIohdzb+efHd55ZUzCOR5sXmhR9Rj1crAHXenInbLIE0b4OmMFk4zp1B1cy4ZRm1pM1WSvbylNv0DuKR1Rgkmy00fky1Gki5gM7/1PDQMXngce6CVz7aa1PZGRnystENChxsgKtX9AoGAaPaxyAvJo2HeW4qZVParvLCKovjX/7okFRtZhCsXb6EQnaWlT8dwNN/l7SgmPA7rCkc86oakKTWj6NJLZtDxrGyuuAqfcYICkWjx/3wvR1XLmbWg/HDM3sXHXpwGWmm+EAyDtuJ39sOHRGR7Tw/KDH4H7lNbcqtkfly2ICDOskU=';
		// 沐风live环境应用私钥
		// $aop->rsaPrivateKey = 'MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCEb0ksx0kOu0cjfry6+l6rs8ADAs1/cOMGyD9EAEuu5nSN0FI5VAkgAeqos5ef4Ql4tRoS6tb/MSuYOsUsEC9oQ36P7toqOPVbbeS3T1oT+By8NAqUMJymMkLwTGeQxkNXQrs5rmquuYHeirR6VCe54rzrOweYR2kIdotersH2twxStum3ERzlwTcYIMrY9z56U1/N5VXso+Zt/v6P6QkcbLRQxxKTskSFO5pwjL/kn0lNMn7lUid5BaTMrM9nHa35MDALXcsrdAVLT5hh4+64IoK71Trt5PNiTqIGzyoK1bqncPvLznPGedow+1SVSlq9bKkFrVyOJEprK8ZDHCwXAgMBAAECggEAQzHDyviCVPsoqRXQ5H3MMwpMzjpJ0fOQ/Qv1LaeIvwEm+h1M2tGMn7TZPyeAMxqXF6urwxVsaKamG+MVz7mWlCxKtvTVtL6Znv4vIeMdLSyiR8uP4oiXsqul0w6xLX+rA0dUf3vDnUt6XVO7JqY0Udh9Skz1GYqB/E1JgYzh1S9f1xPCtVl9OMDviY9lxfEbnUgLgFBJOMk0z7EPo1KEEF1a63ZmU5QevXd0shBHByrtZfvm9MX8E2L/YhV1WIT4ilNUT7NeJw7SGu79gA+5WDBmzsBus0qQLFvp3RGvyplSSNfVW6S5WgtRexo/FQCnv3s0rfnV+xR+kBvSg8+4oQKBgQD4E054aBNrKcD0noqxm87Fd8kyyWlllkDKSqclUvVQtDFgn9fys43DqcxoY1uriGSGOYaEpHRoQtVJRZMfnNs7E4qaL1Khu4lU03WFY+ESWCQ1mtkOZXYOUilKYc6nF8AIMlejRHXVocEnnec3bp5BnTmnmgNgEhQVXJGm8xivJQKBgQCIqk0NTuWnfj16aRacoaa4hZtC2Tf2Ta8pX4CgYyb32pAsTEEuBq3ktq3JDye1m58mWnW1kzSFZg060KH1piZbAWTtFC+EQ6A3vNr2wqjV+GKT9tUVcE+UisV9o1+RymVTl3saewMXjCBbj0MXJtvqzw/l2Y1wg38mRU6AAxnXiwKBgQDgIyl6Fqa84yvImNo9IMZQmir6LQqCU6BUZeDhEzQ8Z6JZZ/KIAXzrtSXPhz4THJeewqjsfV4DuabVnfwQyvs1RDGtn2YsZLHvJ2N+UsDPfz2wBSlqHXft9oQCBZ7eT9IcVcfi5v8ENzK6pat75QEtzW2DJd841Py6VDnxOqEp1QKBgE9dbu+6kL2rHzK2Uo5VhgeEd3zjvo8H4CALuRvrWNb5E17WTcfX0yaOO/AWH/5kSJEyWUdAHHEXqbktLdEFUyLodV8EqO+LgkC8KQDCXOAdpcm9v1L67QwbZsMmnDqDKkLYJoJjS5FiK+xgDxsj0vTSmK3noC7l/nIQL51Br8EvAoGAaXQmRs0I98De3RsUwbUvc1jI++qoxzgAMlTki2aADrCAaz/L8n21Oau4xPlEhUxBGcvzjitDSfmxYmakwxVAT4goIaWOBESDK1P88Uof/nIJraHprSVTHPo0tMMhWlK2ylHb2AdU5guONITVKlEpEGUyOgBfnv83G7ceWXGcCpw=';
		// /** 密钥格式为pkcs1,如何获取私钥请参考;https://opensupport.alipay.com/support/helpcenter/207/201602469554  **/
		// 智高诚sandbox环境应用私钥
		//  $aop->rsaPrivateKey = 'MIIEpQIBAAKCAQEAqpOOdUVLG+GI3j3hg9cmCaRyb1QG9x/G7C8iMl1qGItfUwnQt69cADfyTb/UXGpiakEQ/YzLrH+Ka9/4ucoSIGxMU3n7830yZsFLbzmkbkkb25SRacZN8E4b7SF54fdUZ4OtdymfoGVM4Hk5FumWxS3zcRuXY2pu5AuLWhpck6ujI68koHIFbkNAPfjvD03qjMt5Sszyi5aT02GiMdIN3FaI8GnoPTV1x5fgQyvq8flzWpyXhAFuUGNtTV3hdQLJvCwiBFDSzcLuHJQFZ2dfpl9+8HPzgiwoKxlPR86wpUwIN0qTGo25OfO/mLRw9ElDDPSvb3NYTDwHVnX8WWsKbQIDAQABAoIBAQCRG8Xs7W3f4hVVOr9GMRkiysqu+oSSZm4LLm2g+ubuymHlekwcdwmFBhMTIUW++KGQUpnpmIUL0dQnwPkO1GBnRLoJqZQ0pyThVT6e+CJxz6/rNJAfs5tJ+qi3KetN1+HtzY8b+ETbZlHoBDgUzdJ9G4IljptS75A2X7vEgviOheN1qE0N5KqY60T3GXB6LTs5pJmoT/W4MzAYG2dd29PeWHSn8uk3sA1pIEVppcQg2Cd1kjvBNCGNbfEWT5mzBXiMwKFlZfEcUIPwR3jZXqTU0bRdyVKODBjLU6CZMtxCFSnBpRRUJ6ZbWClfPGlaHGfv4A9IY8rFgSzgB02rtIYBAoGBAPp8DdFrvQnZot4WIJRVLWSnBSpWdwt+efdTaYogMnZ/fdiXk7ukx06ZzLByi3FLBboxYdKozpWpu8DPV6JW0iLtPKiyUTvfoQzKCyi+NpxTbmNi9jnjYPJ4r5WfITidWRGqDPyL8W8BK+q8crLu2QL9GUM6BHk1UAbRF2dK5w/dAoGBAK5VEkUbuElblpXK/RcoC8e68YeAnZ3W41dstFJu/KF9xu64PLGZAx+IZAHjdPSbi3hyLPzSwBOHUrbxJVw8bRAT/XplB5q9fSnLjs7Fg8pTBaL0+1FC9vckMeh5BIDvS0EXOB/A2DEU+L1actpjArMhV7KzDLQRZMXZ4B4GPYPRAoGBAPj9e9bi3AUAnE9be4M3sGnPROkzDh8U2DSsa8rr+n2kefplomryf1R4uenj0w0JYGYXVIBNYR2QnZwp/5jV6Qji/ltK9kkoITVPWgxkGHEI1kBhTRV6GxKsOQ3oIuPeNX3DpikdCyAm7/rk3LdVic7YvNYAxBWgky5ThoodANbZAoGAe2/5E73g6vBS25VzRyYv0ShpRIypDc3OA2UQ+R1k++PXK8iAETBKqdUlGsE3WsuYIZyWhh2jqzAyPR7aWUjf4HaHEFbg34w0R5e+cmIgQu4uG4hjOtKzk6KpQ/YMXk8RdfE+6Bzf90DmLw0QLdnVW4jMU9e7svRt6jmvGxNIE0ECgYEAq5m53Xqr1Wx+W/W6sPskxwG+f8faH6aiHx+HoLylop1hocJWn0u37UrOiYx+Ov13Q1qjjoWTepLZp6dezlc9qEBxPSz5lVH1HWd8sEUF8yDqrU0W5uaKuoRc6FQoWsEDnXSe6YMwegdepkc07UTXA7s912e9wUEaJuGR/6D0c8A=';
		 $aop->rsaPrivateKey = 'MIIEpAIBAAKCAQEApg81EdKMFXhGVibKCYh0ILMFJW+PbVOk6bIqAmBwDPFPHjuqXpWcrFG8QotlQlyJN8aM96ZaiQQLhxEcpI9tKrAvj5v3CWNdUxSR5ewrcww2Qlfb77GrngFLH1YDcuLmUlaq1yue+5NOmOkH4mkc6bwdkPAkpR6w+jE39oLwHqb46D6/DE8n4R8carJlEHpkpROVKh8Dfw7u0b7Qvqf+7PmuHi6AK3Zi+hsgw4bjHi6NjB/ERDSgLmyWBacgsMuB+dF9TlLr/HhEOQuXP+akbyXCcdnrUVeDd0igFyT7p6CxYnhSJDEVipXiUnBJGTXvzhjErF4euK0WWwp5BPUr9wIDAQABAoIBAAeEkrt+07a5Hj4SPX1W/yLn1+jM9ypU6hdmaH55DTmYxyMwQlNL5K7seGBu3SO2+sNaqtEfZ+PiGf+AZ9KPZ7rSBSU0Q2faZsQ3Hy/QlFr+B4rTXXKpkYJyvorpovhVi2XY5J0fLXBoR9umWSQH7DYsvQ3twUr0a8C377eqT+KjS7NOrIcKEVWKj4gWPwfa5C9EQjOhVR5rviYZ/HEaMQBZE6+GrXPeP0Wr8WSOx4Y/iiN/lgYs/r9EaoMNg8hNaLixoipLdUWISFhAJHUtjYmY5Wo2HAzo4lbFllhK6UXqcAKSuktPhz7tOqUyRCZHE+EUHq0Y+/gLEue1oYcXKAECgYEA7Hclok9V83HmG8H7V1QxFR4CpTxq1Cc6sBjBVbqGb8WDyT1dz6D0Fp4whQ8q/+2ZtbaproQ4O7C++4TKKPNj0ZQEjlrLNh/lzpMu2K737ISmwXZfmlahA4CmzKZ7qKRtQki5nifeX6Kk5CvVs5mB9NHY5A7dSsBKI8blbCubr/cCgYEAs8cW4hdCgz57bwtw+29UQ92nzgd0yfuE0OYEmFgzq2iCv0sVdWP3dS16WWV7X5tOqX8z3Hqc+Idp+iZv1ayQPV/RADbG0f2SCevhsAsFb20BB8oUOLt5N8ZSAS4dlY0a76kVK2Wwc5oS2jh40VT5QG3iMiImDZrEMT0KHA8LZAECgYEAgspwJXOOTeXs6eOEeswVjeGYgv6E9C1yl55JqXpPC5mLCA8KSWJ0P+JlYeN+3Cn2f/y1o9J8K//Z0tKi4r2ks3IUhwyPI7PG71iXa8BzXv4MIiuwO3S5AG/zUnSvJxszV5tUF7djlzAl1hKs0/cPW3OKbLIQEl2DZICJuyfvqAcCgYAv+69r4PFrvj2Lwe4B7hD7nCmxn+PYFT250+reDoyb72UWUaAEmQ3vRJgnTCLFvdoc+0qISmGjI+FxVtj6mvhUqUJLYFNosNlNtJukNQzaVKm1voXvLnqIHHK+xeQ3ilXqKaLw1k9mS3VEsVXt6VQtkiaRYvPtJaW/zp7oJkvQAQKBgQCdcEgip5ILSBUJzEYlo2iaQSxMrz/2LqG+WxEH0Cnjba2UZGrMR1Ikcur9KKiso3dbuWZyMexUk/CDXeJHD4GOApVEKkuNlydk5g407IiLnXiQZsE3THYE4qNcINaRBrrp6yo5rX3X0z+39DkqVl8Cs2z4u8mW1vtW+szS7D74aw==';
		// 智高诚live环境应用私钥
		// $aop->rsaPrivateKey = 'MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQDZobQ489+rZUHLNgb0FshekHe56DFEfc9clBRc9PVLXQ0j5rk9TZfk5mb8Vc+iyxR4l/46Tr7IW3mUHGQ+ok/Oo6aTqUULUgJYief/+YHo3L57kRoyIGvDAQjd9+NsxEOJZ2nPLLIGwkN+6ifsgOTFgp7s+gY3tMFJ9pYat/94fHtvRwzpSeqDVUatqdGwBvgXGykiWDKr8ONbxHf5LioWEHN+da23Thmcl+VQd2JVuHHuxN74qGc2P3ZL+hGhSXGIQ1CKellVwNoG0LwbI2iAh2S7VGN8dQmNFX4crNRicygMVyW9AthLjyg6+9xBDLeMtf/mbtIMmeigtqFzz1ubAgMBAAECggEAC5N8YKMoPJewPjzrdcRYeB87HxpotHn0s7n0s1UcTxvt/QDizY35DGXtCHMQDlq7BgcfsL5Li6DCAMzZ0DMWB6nQzH3ufEGqekcrngQJkvda8nuvZwcudDrz28q5wClYZlCn4itAdPeUW4XdBcl9Ybwm8/gAqKnmtiZ1qYor/p6XUE+StH5nlleJwA20848Nd00wBiQUcnOmHgJnwDVgARA98TQdD7Ik+Wi0XxrN9s8y2AsjuKzw/tsECXlZQxSbpN37dbLV88quBeardXt/fX2r42Poy1UOKzDDZbv4f/VpJcaIqvqlQfCD+i6K6r6g2E14YQbXboRYbmyV0bxsMQKBgQD75a4i/RJCU6qUd08UFTH1XG1gyeu97MARhhkB5L/fagRs7VrFNO9OEvyBDxVtU+zycgwgx/DrzyWfAwwbtGj7DqCtlL+oiMIVrRRQBdXIo4KRK00oDjC/zak5RIhQ+8u7oJrBC6dXPBWtp/YmNaBC0+TFd2xupmS49e9JdoTAHQKBgQDdLSYhlS/d4xAtwz7oZhqzPqt7buM7uJMJOx7r07lUCiy0W8k6L0xi/yEP9tThWrb2EcyWjFEitMvJJiprGT33wxlu1+RtojVq3LIwJdRh9QVQCHqpM2GzCawdl7YxvqM61mOmO+jHXqfll/pSOSJ2ROlD8aMIrcBaNC1nGAEtFwKBgQDx4XwUhvSIkjSjeemKfEvLsuQo49wmNPe+HAlZYyHH09LKEiVuZsVAMEUdXLGTmNpXeKIivDuhA/m5NkDjPZrtMP+jjsl3eVL9Y4S0ztWZY0FWSsE9LFstYrwTjLZlJVReJ/tSUfFvd/fNGBLqX+YzJatw3ptVqRvg6+/JmDAjFQKBgAfQD3fCOFWjLrAfJHq7GJhaT15l1VsHsxHxZ6825GYGkfuw/lOy1gTtNDLHKk/nj2zzxgFPZZJPRp+NXJQ56Ql2d9CFickhoLdsolK3E2B+cjiYhBSz/vB/F/hXopTxQfzTE+QMW7WnL1EZ5DrBT+lTl9XRlEu7L39ANpZcr7XzAoGAYneCusU2aKbQV1oYb489vJ/XFNNqVPzK2/ZSfPJQeMc8WgtIgCIUs4clpRjZPdq9nnPbGfDXq6tZudzI3qmMd3KugXBtay2lxkas/m69rYWgK93sonfojF/uY02H3iNA40DG8EmrII0TrPl6k6pyxwaAZgPljSlDbErSmoG6X8A=';
		// $aop->rsaPrivateKey = 'MIIEvwIBADANBgkqhkiG9w0BAQEFAASCBKkwggSlAgEAAoIBAQCat3Q8TGzgczJlEy97JCTUFJn4OiHawhdQ4ylCgNiWWrlyng+w8C0cNYPwEqXbpN/zqtRIR0TykxrIkLFZ1MKUI/54lzkna27camMuGSCTaKUnBK28KUqD697wBlxBJpMvJZ1h/f+/5UP07XBbqaHMgKVmpNi6SvX5J0ouB+M3YNjuctN0o8FJo10OKF9RjJ5qSP8+5DtGdB6yb1FWbpp0MM6/HKwXqoXmF58VH8M6jyjGqhnCDMLwbQyFf1ZlKKO7D5WiiE2f9BCcdPLzVGjO9ogb93VSgHdoPG1cMSpm/RE/3f5L07ZBLwV+ivm+oXeisJp5XtvQTgFJFMmUl2uxAgMBAAECggEBAJTfE7x1uYobrpEtbdGqzLk5fZIptau+eRr/ChOQ0VeTwr/0MZsK8A0lvWfDOc7ojgn0BcHqugBD5lC5Ub3jiLttCw5UTM2OhaUXxYl06jCNT+UEjnvwq1/XFbSWGi0ihhumsRK6il3GqKZD1oqM5kBWRVFIK7bOLHLrCGjUdCEyyPM2YLgciHcMoSPfsbXF6cW6A/UOSkNiX/blH96I1+AuFdWneMk9KfsF+aowJnqm+F4xDXbpruFPauHR/oTyRfC1JZ+w/pkNAQbz5VX4f90IvvWXV3jc3v2hTEAXzHhS/LiHVqp7lKZE/GTqK/EC6OLL+FVXN2yILl8LN4WqH4UCgYEA+0tVdoOvG5D7fGh41yh/5g195xwEgcjkNcdpD14EpPhLRQJMe1rIOai9cGGqEestoiexxbr1S49he+BF/Ii/b+O/HsfeAXsCr4dXoumEE4qcgbziFGem5x4Zp6CG29G/TZ5K8CHtAPZB7Lp8bll+aA+rOYOaj7xpel6DZsEjO9sCgYEAnZ0kSfgK6WVZYIRtJcZlUFZx7m2RoByGG8/K5EG8HFBG3KWj2JPXjimATpmy0ZvXSiMM2tJPA57nT/akobUUJaQLttmIvnYcgwInEQz8KB5Swh/wm1iHmgfPPkvgfeBZc0D5Dhl1f6eAewDqW7C/NEQMAOCHa8N7hMvYyZDbsmMCgYEAmOtR+YnO4F6Muzsz9fJ+SjeBm0bQc04VmahchW54Mw+pdjgc5J/s4jGN/jpgbQEJRvkS1DmeFboN330t+awZmvQjlI6ZyZramogoy0mBBwc9kDGp/jLJPTFy+S/VgSUVXh1qitCKUiCJI46kM96f7qFCWAB+6OMF6OJk4f27/CsCgYBn67OAne4741oh3E7HCF/Gr6ihJ1dMNWJrNf+1rm3kUT3Xv9MfOqN2lYCG0qpnsBQsSp3wLZhxb7VeMOZtxKILC3W50wZpZiD4dFPj1ybvIMc6Par8EkweUCXiEk9rT6BK8L0GAd1KFNwOvhTH7eq0AGXVsjU35YUskudWR4/DtwKBgQCueujFS20NYlzakXC9NncZSTOeYdV8cVPxqG0RlNNJ5fl8NrsBei6hw8yPz+kmX3pUiY3kLvI7rcITMdP5OPA3bGy3y9OFWBldx2TC0vCHKeYQKfBV5/0yTv4FKep2CROcsTUuizn86SJQayERcZ1xHaNfC6Zf65Nz1wnkpwmc5w==';
		// 构建证书的完整路径
		

		// /** 应用公钥证书路径，下载后保存位置的绝对路径  **/
		// 沐风sandbox环境应用公钥
		// $appCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/appPublicCert.crt";
		// 沐风live环境应用公钥
		// $appCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/certlive/appCertPublicKey_2021004124650959.crt";
		// 智高诚sandbox环境应用公钥
		// $appCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/zgccertlive/sandbox/appPublicCert.crt";
		// 智高诚live环境应用公钥
		// $appCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/zgccertlive/appCertPublicKey.crt";
		// $appCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/zgccertlive/certification/appCertPublicKey_2021004142615678.crt";
			// $appCertPath = $moduleDir . '/zgccertlive/sandbox/appPublicCert.crt';
			$appCertPath = $moduleDir . '/zgccertlive/sandbox260616/appPublicCert.crt';
			if (!file_exists($appCertPath) || !is_readable($appCertPath)) {
				PrestaShopLogger::addLog('Error: Alipay App Public Certificate file not found or not readable at ' . $appCertPath, 3);
				$this->errors[] = $this->trans('Alipay configuration error: App Public Certificate file is missing or unreadable.', [], 'Modules.TinlikeValidation.Shop');
				Tools::redirect($link->getPageLink('order', true, null, ['step' => 3]));
				return;
			}
			PrestaShopLogger::addLog('debug alipay app cert path: ' . $appCertPath, 1);

		// /** 支付宝公钥证书路径，下载后保存位置的绝对路径 **/
		// 沐风sandbox环境支付宝公钥
		// $alipayCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/alipayPublicCert.crt";
		// 沐风live环境支付宝公钥
		// $alipayCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/certlive/alipayCertPublicKey_RSA2.crt";
		// 智高诚sandbox环境支付宝公钥
		//    $alipayCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/zgccertlive/sandbox/alipayPublicCert.crt";
		//    $alipayCertPath = $moduleDir . '/zgccertlive/sandbox/alipayPublicCert.crt';
		   $alipayCertPath = $moduleDir . '/zgccertlive/sandbox260616/alipayPublicCert.crt';
		   if (!file_exists($alipayCertPath) || !is_readable($alipayCertPath)) {
				PrestaShopLogger::addLog('Error: Alipay Public Certificate file not found or not readable at ' . $alipayCertPath, 3);
				$this->errors[] = $this->trans('Alipay configuration error: Alipay Public Certificate file is missing or unreadable.', [], 'Modules.TinlikeValidation.Shop');
				Tools::redirect($link->getPageLink('order', true, null, ['step' => 3]));
				return;
			}
		   PrestaShopLogger::addLog('debug alipay public cert path: ' . $alipayCertPath, 1);
		// 智高诚live环境支付宝公钥
		// $alipayCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/zgccertlive/alipayPublicKey_RSA2.crt";
		// $alipayCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/zgccertlive/certification/alipayCertPublicKey_RSA2.crt";

		// /** 支付宝公钥证书路径，下载后保存位置的绝对路径 **/
		// 沐风sandbox环境支付宝根证书
		// $rootCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/alipayRootCert.crt";
		// 沐风live环境支付宝根证书
		// $rootCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/certlive/alipayRootCert.crt";
		// 智高诚sandbox环境支付宝根证书
		//    $rootCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/zgccertlive/sandbox/alipayRootCert.crt";
		//    $rootCertPath = $moduleDir . '/zgccertlive/sandbox/alipayRootCert.crt';
		   $rootCertPath = $moduleDir . '/zgccertlive/sandbox260616/alipayRootCert.crt';
		   if (!file_exists($rootCertPath) || !is_readable($rootCertPath)) {
				PrestaShopLogger::addLog('Error: Alipay Root Certificate file not found or not readable at ' . $rootCertPath, 3);
				$this->errors[] = $this->trans('Alipay configuration error: Alipay Root Certificate file is missing or unreadable.', [], 'Modules.TinlikeValidation.Shop');
				Tools::redirect($link->getPageLink('order', true, null, ['step' => 3]));
				return;
			}
		   PrestaShopLogger::addLog('debug alipay root cert path: ' . $rootCertPath, 1);

		// /** 设置签名类型 **/
		$aop->signType= "RSA2";

		// /** 设置请求格式,固定值json **/
		$aop->format = "json";

		// /** 设置编码格式 **/
		$aop->charset = "utf-8";

		// var_dump($aop->charset);

		// /** 调用getPublicKey从支付宝公钥证书中提取公钥 **/
		$aop->alipayrsaPublicKey = $aop->getPublicKey($alipayCertPath);

		// /** 是否校验自动下载的支付宝公钥证书，如果开启校验要保证支付宝根证书在有效期内 **/
		$aop->isCheckAlipayPublicCert = true;

		// /** 调用getCertSN获取证书序列号 **/
		$aop->appCertSN = $aop->getCertSN($appCertPath);

		// /** 调用getRootCertSN获取支付宝根证书序列号 **/
		$aop->alipayRootCertSN = $aop->getRootCertSN($rootCertPath);

		$request = new  AlipayTradePagePayRequest();

		// $orderNumber = date('YmdHis') . rand(1000, 9999);

		// /** 设置业务参数 **/
		$bizContent = "{" .
			"\"out_trade_no\":\"$orderNumber\"," .
			"\"product_code\":\"FAST_INSTANT_TRADE_PAY\"," .//销售产品码,固定值
			"\"total_amount\":\"$orderAmount\"," . // 订单金额，使用从URL获取的值
			"\"subject\":\"ChatGPT账号\"," .
			"\"body\":\"订单描述\"" .
		"}";

		$request->setBizContent($bizContent);

		PrestaShopLogger::addLog('debug alipay request bizContent: ' . $bizContent, 1);

		// /**注：支付结果以异步通知为准，不能以同步返回为准，因为如果实际支付成功，但因为外力因素，如断网、断电等导致页面没有跳转，则无法接收到同步通知；**/

		// /** 支付完成的跳转地址,用于用户视觉感知支付已成功，传值外网可以访问的地址，如果同步未跳转可参考该文档进行确认：https://opensupport.alipay.com/support/helpcenter/193/201602474937 **/
		
		// $request->setReturnUrl("http://mamppro.com/en/order-confirmation"); //http://mamppro.com/en/order-confirmation

		// $cart = $this->context->cart;
		// if ($cart->id_customer == 0 || $cart->id_address_delivery == 0 || $cart->id_address_invoice == 0 || !$this->module->active)
		// 	Tools::redirect('index.php?controller=order&step=1');
		
		// $returnUrl = "http://mamppro.com?param1=".$variable1."&param2=".$variable2;
		// $returnUrl = 'http://mamppro.com/index.php?controller=order-confirmation&id_cart='.$cart->id.'&id_module='.$this->module->id.'&id_order='.$this->module->currentOrder.'&key='.$customer->secure_key;
		
		// Check that this payment option is still available in case the customer changed his address just before the end of the checkout process
		// $authorized = false;
		// foreach (Module::getPaymentModules() as $module)
		// 	if ($module['name'] == 'tinlike')
		// 	{
		// 		$authorized = true;
		// 		break;
		// 	}
		// if (!$authorized)
		// 	die($this->module->l('This payment method is not available.', 'validation'));

		// $customer = new Customer($cart->id_customer);
	
		// if (!Validate::isLoadedObject($customer))
		// 	Tools::redirect('index.php?controller=order&step=1');

		// $currency = $this->context->currency;
		// $total = (float)$cart->getOrderTotal(true, Cart::BOTH);
		
		// $status = Configuration::get('PS_OS_ERROR');

		// $this->module->validateOrder($cart->id, $status, $total, $this->module->displayName, NULL, array(), (int)$currency->id, false, $customer->secure_key);
		
		// $returnUrl = 'http://mamppro.com/index.php?controller=order-confirmation&id_cart='.$cart->id.'&id_module='.$this->module->id.'&id_order='.$this->module->currentOrder.'&key='.$customer->secure_key;

		// $returnUrl = 'http://mamppro.com/en/module/tinlike/paymentorder';
		
		// $returnUrl = 'http://mamppro.com/en/module/tinlike/paymentorder?orderAmount=' . $orderAmount;
		// $aliPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $totalPrice, 'productId' => $productId, 'quantity' => $quantity));
		
		// $moduleName = "tinlike";
		$moduleName = $this->module->name; 
		// $returnUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $totalPrice, 'productId' => $productId, 'quantity' => $quantity));
		// $returnUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $orderAmount, 'productId' => $productId, 'quantity' => $quantity));
		// $returnUrl = $link->getModuleLink($moduleName, "order-history");
		// $returnUrl = $link->getModuleLink("order-history");
		$returnUrl = $link->getPageLink('history', true);
		// 获取 token
		// $static_token = Tools::getToken(false);
		// $token = Tools::getToken();

		// var_dump("static_token");
		// var_dump($static_token);
		// var_dump($token);
		// $static_token = "5ihWloQki81K32oA9UTIur0rakUjmdzcxn9DJP6Y";
		// die;

		// $returnUrl = $link->getPageLink('history', true) . '?auth_key=' . $static_token;
		// die; 
		// var_dump("return url");
		// var_dump($returnUrl);
		// $returnUrl = "http://mamppro.com/en/order-history";
		// $returnUrl = "http://mamppro.com/en/module/tinlike/paymentnotify";
		// $returnUrl = $link->getModuleLink($moduleName, "paymentnotify", array('orderAmount' => $orderAmount, 'orderNumber' => $orderNumber));
		// 使用 $this->static_token 而不是 $static_token
        $notifyUrl = $link->getModuleLink($moduleName, 'paymentnotify', array(
            'orderAmount' => $orderAmount,
            'orderNumber' => $orderNumber,
            'auth_key' => $this->static_token // 使用 $this->static_token
        ));
		// var_dump("notify url");
		// var_dump($notifyUrl);
		// die;
		// $returnUrl = $link->getModuleLink($moduleName, "paymentnotify", array('orderAmount' => $orderAmount, 'orderNumber' => $orderNumber));
		// var_dump("returnUrl");
		// var_dump($returnUrl);
		// die;
		// http://mamppro.com/en/module/tinlike/paidorder
		// var_dump("module name1");
		// var_dump($this->module->name);
		// var_dump("module name2"); 
		// var_dump($this->name);
		// var_dump("return url");
		// var_dump($returnUrl);
		// die;
		$request->setReturnUrl($returnUrl);

		// Tools::redirect('index.php?controller=order-confirmation&id_cart='.$cart->id.'&id_module='.$this->module->id.'&id_order='.$this->module->currentOrder.'&key='.$customer->secure_key);


		// /** 异步通知地址，以http或者https开头的，商户外网可以post访问的异步地址，用于接收支付宝返回的支付结果，如果未收到该通知可参考该文档进行确认：https://opensupport.alipay.com/support/helpcenter/193/201602475759 **/
		// $request->setNotifyUrl("");
		$request->setNotifyUrl($notifyUrl);

		// var_dump($request);

		// /** 调用SDK生成form表单 **/
		$result = ''; // 初始化为空字符串
		try {
			$result = $aop->pageExecute($request); 

			// 记录原始结果，即使为空也记录
			PrestaShopLogger::addLog('debug alipay pageExecute raw result: ' . $result, 1);

			// 检查结果是否为空或只包含空白字符
			if (empty(trim($result))) {
				$this->errors[] = $this->trans('Alipay payment gateway returned an empty or invalid response. Please check Alipay logs or contact customer service.', [], 'Modules.TinlikeValidation.Shop');
				Tools::redirect($link->getPageLink('order', true, null, ['step' => 3])); // 或者其他合适的错误页面
				return;
			}

			// 如果结果不为空，直接输出并退出，因为这是支付宝返回的HTML表单
			echo $result;
			exit;

		} catch (Exception $e) {
			PrestaShopLogger::addLog('debug alipay pageExecute exception: ' . $e->getMessage() . ' Trace: ' . $e->getTraceAsString(), 3);
			$this->errors[] = $this->trans('Alipay payment processing error: %s. Please try again or contact customer service.', [$e->getMessage()], 'Modules.TinlikeValidation.Shop');
			Tools::redirect($link->getPageLink('order', true, null, ['step' => 3])); // 或者其他合适的错误页面
			return;
		}

		// 这行代码在 try-catch 块中已经处理了所有情况，不应该再执行到这里，可以移除或作为最后的保险
		// die($result);

		// $cart = $this->context->cart;
		// if ($cart->id_customer == 0 || $cart->id_address_delivery == 0 || $cart->id_address_invoice == 0 || !$this->module->active)
		// 	Tools::redirect('index.php?controller=order&step=1');

		// Check that this payment option is still available in case the customer changed his address just before the end of the checkout process
		// $authorized = false;
		// foreach (Module::getPaymentModules() as $module)
		// 	if ($module['name'] == 'tinlike')
		// 	{
		// 		$authorized = true;
		// 		break;
		// 	}
		// if (!$authorized)
		// 	die($this->module->l('This payment method is not available.', 'validation'));
			
		// $customer = new Customer($cart->id_customer);
		
		// if (!Validate::isLoadedObject($customer))
		// 	Tools::redirect('index.php?controller=order&step=1');
			
		// $currency = $this->context->currency;
		// $total = (float)$cart->getOrderTotal(true, Cart::BOTH);
		
		// $status = Configuration::get('PS_OS_ERROR');
		
		// $alipay_config = array(
		// 	'service' => $this->module->service,
		// 	'partner' => $this->module->partner,
		// 	'key' => $this->module->key,
		// );
		
		// $alipay = new Alipay($alipay_config);
		// $verify_result = $alipay->verifyReturn();

		// if($verify_result)
		// {
        //     $status = Configuration::get('PS_OS_PAYMENT');
		// }

		// $this->module->validateOrder($cart->id, $status, $total, $this->module->displayName, NULL, array(), (int)$currency->id, false, $customer->secure_key);
		
		// die;
		// var_dump("validation end1");

		// Tools::redirect('index.php?controller=order-confirmation&id_cart='.$cart->id.'&id_module='.$this->module->id.'&id_order='.$this->module->currentOrder.'&key='.$customer->secure_key);

		// var_dump("validation end2");
	}
}
