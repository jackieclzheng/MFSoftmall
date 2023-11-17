<?php

// require 'aop/AopCertClient.php';
// require 'aop/request/AlipayTradePagePayRequest.php';

// <?php
// require_once '../aop/AopClient.php';
// require_once '../aop/AopCertClient.php';
// require_once '../aop/AopCertification.php';
// require_once '../aop/AlipayConfig.php';
// require_once '../aop/request/AlipayTradePagePayRequest.php';

// $privateKey = "MIIEogIBAAKCAQEAlynnwONKjqYA7jLWBJ18yM7Nv0+Y09Zyj6p/+oBa9GbYum6T+5Belg/ZjjITifX7jRDe9BpIh/IauB1FGki1N0eDLMh7htLbmHYt3Lbccm2rjisaaWOGMwWWjH3+0C3GEn1pvS5FNmPg/98sdTb9p5CpE51K5SpZLVwAVPaUL048DZK9EnXggzdwhPk/Wa4i4/vC9sYWBsIe7tcsDclVJhfa23A3COtoqHCYkLXoTFADBjrgv5j2IoJTzYGsREXDUJiAjqOj1Kbhlc1vkHthCiw3Nyz/TlxeC63iJQZV1vNK12MqW6OnBBv/P4AFlk2qi/guziM146W3QHPcTYnk5wIDAQABAoIBACaTri4+kydmW/RuCsowusiwZjd9g74EC0Z4t6JhIVUf7g1d7OwVQt4++0FbrDrYCLNOa+eV0Y7IDWORLLJxfbW2zVYfb87PfvUgq8GY9RdKv65Pd7UPjg71TR9bhCzykYrkcJiz9zvTL3d9J+Zd+0vJEi0MRjHHpex6fycvqk+L215ZYT7pE3xfjEhK3sF76kwKu7PWFwP5wh0YaXzQnLpRbpliwGlcPLUo6dtOQAMtuTLGtR4HY2R2T/kB0dkCCXPsaoXqIXEh+Y5tnGXjjS3tJYEEPE6LpU/9b3QjGcfgTp+32KOeqMO8LBPA6CcH988DwjEcIkTl6Ap/SAR5wukCgYEA+g2WGB8AqsK5yr94eWvP3tSwnL5DFvE1juUBvFQ28BpR45m9ExxF1QhaIRW9bFjP8pTTCvjx2aDRL02mQTKwTAWM5x/AlHuhm6+K3YvWDXVa+RdiQfoan18715HiVxMGCOQsDFKkMduaeF2flS8YzQybA8S90NiIw0iogv9qrMsCgYEAmsI+nwnM4Q34r5XaDghG35Ld/N6PGye4pM+84EEX62//Uf71V/7CeWJRGvryMDlFX6VnKcgdTRdsiFK00VF5gmf95KyrQzeZrHJD73Dg2iXq1BQpvdpXg0J3tpRjIqywtonqSfUcOlRgCg8+xiaUt25CCr392zF347Dnw9d0YNUCgYBY++C/8LhyDB3F0uFyhDVTHOlEvkhtr6TZlxFJDccHJrahgiJQ3KzVJMW+JFhmaCyILQH1U6XtRldqt/1EEl++jfMYhKoprN1T4+JM+OhRncOkBPhIdlJnCKLpEdc0GWb6Xwh10irwOy/7SYXytvHidmvrqWXLHmN86yxcgbxahQKBgDOeJErhdu99vHu8LJ3PjuwVTWuBRBQXnJOEIohdzb+efHd55ZUzCOR5sXmhR9Rj1crAHXenInbLIE0b4OmMFk4zp1B1cy4ZRm1pM1WSvbylNv0DuKR1Rgkmy00fky1Gki5gM7/1PDQMXngce6CVz7aa1PZGRnystENChxsgKtX9AoGAaPaxyAvJo2HeW4qZVParvLCKovjX/7okFRtZhCsXb6EQnaWlT8dwNN/l7SgmPA7rCkc86oakKTWj6NJLZtDxrGyuuAqfcYICkWjx/3wvR1XLmbWg/HDM3sXHXpwGWmm+EAyDtuJ39sOHRGR7Tw/KDH4H7lNbcqtkfly2ICDOskU=";
// $alipayPublicKey = "MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAkWTS8FEvlrTTMB9hoxwZLOb/910rlLk9pdOKan0j4Umxivs04faIBouDW4sgyuJUqm+KiLpScsUru5p3uoCtye8lYk5DLiZN72nmbRCvQfdfrjk4as3kqqW0PGeTgdjj+ZQD+VSg7y5Wwa4PwQrRxn+yJEt6CPeimR7G7uUDO4psOmaETmf9PM8x/gWIx1SBcpOdVb446vQAngrlRjbIccMqG3BgB22KNAOKLfZjQpTaC6ySIE0cPC4F07JJrZO6DqolYs9qczE1JqMdyO/E6XyIxM6GaIsVZHkClI202w8QyKo+o7str8BuIZLnkiAkCNJ25usVzmcE07k1V8Fc+QIDAQAB";
// $alipayConfig = new AlipayConfig();
// $alipayConfig->setServerUrl("https://openapi-sandbox.dl.alipaydev.com/gateway.do");
// $alipayConfig->setAppId("9021000131683276");
// $alipayConfig->setPrivateKey($privateKey);
// $alipayConfig->setFormat("json");
// $alipayConfig->setAlipayPublicKey($alipayPublicKey);
// $alipayConfig->setCharset("UTF-8");
// $alipayConfig->setSignType("RSA2");
// $alipayClient = new AopClient($alipayConfig);
// $request = new AlipayTradePagePayRequest();
// $request->setBizContent("{".
// 	"\"out_trade_no\":\"20150320010101001\",".
// 	"\"total_amount\":\"88.88\",".
// 	"\"subject\":\"Iphone6 16G\",".
// 	"\"product_code\":\"FAST_INSTANT_TRADE_PAY\"".
// "}");
// $responseResult = $alipayClient->pageExecute($request);
// echo $responseResult;


// <?php
// require_once '../aop/AopClient.php';
// require_once '../aop/AopCertClient.php';
// require_once '../aop/AopCertification.php';
// require_once '../aop/AlipayConfig.php';
// require_once '../aop/request/AlipayTradeWapPayRequest.php';

// $privateKey = "MIIEogIBAAKCAQEAlynnwONKjqYA7jLWBJ18yM7Nv0+Y09Zyj6p/+oBa9GbYum6T+5Belg/ZjjITifX7jRDe9BpIh/IauB1FGki1N0eDLMh7htLbmHYt3Lbccm2rjisaaWOGMwWWjH3+0C3GEn1pvS5FNmPg/98sdTb9p5CpE51K5SpZLVwAVPaUL048DZK9EnXggzdwhPk/Wa4i4/vC9sYWBsIe7tcsDclVJhfa23A3COtoqHCYkLXoTFADBjrgv5j2IoJTzYGsREXDUJiAjqOj1Kbhlc1vkHthCiw3Nyz/TlxeC63iJQZV1vNK12MqW6OnBBv/P4AFlk2qi/guziM146W3QHPcTYnk5wIDAQABAoIBACaTri4+kydmW/RuCsowusiwZjd9g74EC0Z4t6JhIVUf7g1d7OwVQt4++0FbrDrYCLNOa+eV0Y7IDWORLLJxfbW2zVYfb87PfvUgq8GY9RdKv65Pd7UPjg71TR9bhCzykYrkcJiz9zvTL3d9J+Zd+0vJEi0MRjHHpex6fycvqk+L215ZYT7pE3xfjEhK3sF76kwKu7PWFwP5wh0YaXzQnLpRbpliwGlcPLUo6dtOQAMtuTLGtR4HY2R2T/kB0dkCCXPsaoXqIXEh+Y5tnGXjjS3tJYEEPE6LpU/9b3QjGcfgTp+32KOeqMO8LBPA6CcH988DwjEcIkTl6Ap/SAR5wukCgYEA+g2WGB8AqsK5yr94eWvP3tSwnL5DFvE1juUBvFQ28BpR45m9ExxF1QhaIRW9bFjP8pTTCvjx2aDRL02mQTKwTAWM5x/AlHuhm6+K3YvWDXVa+RdiQfoan18715HiVxMGCOQsDFKkMduaeF2flS8YzQybA8S90NiIw0iogv9qrMsCgYEAmsI+nwnM4Q34r5XaDghG35Ld/N6PGye4pM+84EEX62//Uf71V/7CeWJRGvryMDlFX6VnKcgdTRdsiFK00VF5gmf95KyrQzeZrHJD73Dg2iXq1BQpvdpXg0J3tpRjIqywtonqSfUcOlRgCg8+xiaUt25CCr392zF347Dnw9d0YNUCgYBY++C/8LhyDB3F0uFyhDVTHOlEvkhtr6TZlxFJDccHJrahgiJQ3KzVJMW+JFhmaCyILQH1U6XtRldqt/1EEl++jfMYhKoprN1T4+JM+OhRncOkBPhIdlJnCKLpEdc0GWb6Xwh10irwOy/7SYXytvHidmvrqWXLHmN86yxcgbxahQKBgDOeJErhdu99vHu8LJ3PjuwVTWuBRBQXnJOEIohdzb+efHd55ZUzCOR5sXmhR9Rj1crAHXenInbLIE0b4OmMFk4zp1B1cy4ZRm1pM1WSvbylNv0DuKR1Rgkmy00fky1Gki5gM7/1PDQMXngce6CVz7aa1PZGRnystENChxsgKtX9AoGAaPaxyAvJo2HeW4qZVParvLCKovjX/7okFRtZhCsXb6EQnaWlT8dwNN/l7SgmPA7rCkc86oakKTWj6NJLZtDxrGyuuAqfcYICkWjx/3wvR1XLmbWg/HDM3sXHXpwGWmm+EAyDtuJ39sOHRGR7Tw/KDH4H7lNbcqtkfly2ICDOskU=";
// $alipayConfig = new AlipayConfig();
// $alipayConfig->setPrivateKey($privateKey);
// $alipayConfig->setServerUrl("https://openapi-sandbox.dl.alipaydev.com/gateway.do");
// $alipayConfig->setAppId("9021000131683276");
// $alipayConfig->setCharset("UTF-8");
// $alipayConfig->setSignType("RSA2");
// $alipayConfig->setEncryptKey("");
// $alipayConfig->setFormat("json");
// $alipayConfig->setAppCertContent("-----BEGIN CERTIFICATE-----\nMIIDmTCCAoGgAwIBAgIQICMREqAaAsdT5z8tg70eCzANBgkqhkiG9w0BAQsFADCBkTELMAkGA1UE\nBhMCQ04xGzAZBgNVBAoMEkFudCBGaW5hbmNpYWwgdGVzdDElMCMGA1UECwwcQ2VydGlmaWNhdGlv\nbiBBdXRob3JpdHkgdGVzdDE+MDwGA1UEAww1QW50IEZpbmFuY2lhbCBDZXJ0aWZpY2F0aW9uIEF1\ndGhvcml0eSBDbGFzcyAyIFIxIHRlc3QwHhcNMjMxMTEyMDk0NTA5WhcNMjQxMTE2MDk0NTA5WjBr\nMQswCQYDVQQGEwJDTjEfMB0GA1UECgwWYml3bWhnNzEwM0BzYW5kYm94LmNvbTEPMA0GA1UECwwG\nQWxpcGF5MSowKAYDVQQDDCEyMDg4NzIxMDIxMzYxODIxLTkwMjEwMDAxMzE2ODMyNzYwggEiMA0G\nCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQCXKefA40qOpgDuMtYEnXzIzs2/T5jT1nKPqn/6gFr0\nZti6bpP7kF6WD9mOMhOJ9fuNEN70GkiH8hq4HUUaSLU3R4MsyHuG0tuYdi3cttxybauOKxppY4Yz\nBZaMff7QLcYSfWm9LkU2Y+D/3yx1Nv2nkKkTnUrlKlktXABU9pQvTjwNkr0SdeCDN3CE+T9ZriLj\n+8L2xhYGwh7u1ywNyVUmF9rbcDcI62iocJiQtehMUAMGOuC/mPYiglPNgaxERcNQmICOo6PUpuGV\nzW+Qe2EKLDc3LP9OXF4LreIlBlXW80rXYypbo6cEG/8/gAWWTaqL+C7OIzXjpbdAc9xNieTnAgMB\nAAGjEjAQMA4GA1UdDwEB/wQEAwIE8DANBgkqhkiG9w0BAQsFAAOCAQEAR4GWn0UsYoxKep9QdRhw\n4LeiEOe54ieHQrKqUEUktW7cQICa2pOXTsSbnCNCRsgLoOiRyr95oB3wIGdTCJUdCt56khON0oYD\nanyOstPUdFR13BGPomYh1JfqEfgHVwYSy1t4Og2PISu8AKgrwxWig0yg6OpECnsvn6kDqnGHSzZk\niSkADfIvulxZa5atmLUVaA7gVKGK1ZNA5jkZaOYaf4AR3zoX2L5o/NO/smDx1tRR2xg5wzwnBdKJ\nsASKeAh9ErWQB9ohgzGNFqms/3II8myQok/v2L2qE85OAHxQ7yw9GezEVQtPXY2kU/fXvuuJujt7\nDQw1iwhCT8Z72+3+wQ==\n-----END CERTIFICATE-----");
// $alipayConfig->setAlipayPublicCertContent("-----BEGIN CERTIFICATE-----\nMIIDszCCApugAwIBAgIQICMRE+yZhjN/4DxVwvCa/TANBgkqhkiG9w0BAQsFADCBkTELMAkGA1UE\nBhMCQ04xGzAZBgNVBAoMEkFudCBGaW5hbmNpYWwgdGVzdDElMCMGA1UECwwcQ2VydGlmaWNhdGlv\nbiBBdXRob3JpdHkgdGVzdDE+MDwGA1UEAww1QW50IEZpbmFuY2lhbCBDZXJ0aWZpY2F0aW9uIEF1\ndGhvcml0eSBDbGFzcyAyIFIxIHRlc3QwHhcNMjMxMTEzMDI0NzA1WhcNMjQxMTEyMDI0NzA1WjCB\nhDELMAkGA1UEBhMCQ04xHzAdBgNVBAoMFmJpd21oZzcxMDNAc2FuZGJveC5jb20xDzANBgNVBAsM\nBkFsaXBheTFDMEEGA1UEAww65pSv5LuY5a6dKOS4reWbvSnnvZHnu5zmioDmnK/mnInpmZDlhazl\nj7gtMjA4ODcyMTAyMTM2MTgyMTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAJFk0vBR\nL5a00zAfYaMcGSzm//ddK5S5PaXTimp9I+FJsYr7NOH2iAaLg1uLIMriVKpvioi6UnLFK7uad7qA\nrcnvJWJOQy4mTe9p5m0Qr0H3X645OGrN5KqltDxnk4HY4/mUA/lUoO8uVsGuD8EK0cZ/siRLegj3\nopkexu7lAzuKbDpmhE5n/TzPMf4FiMdUgXKTnVW+OOr0AJ4K5UY2yHHDKhtwYAdtijQDii32Y0KU\n2guskiBNHDwuBdOySa2Tug6qJWLPanMxNSajHcjvxOl8iMTOhmiLFWR5ApSNtNsPEMiqPqO7La/A\nbiGS55IgJAjSdubrFc5nBNO5NVfBXPkCAwEAAaMSMBAwDgYDVR0PAQH/BAQDAgTwMA0GCSqGSIb3\nDQEBCwUAA4IBAQCv0/h0BhZ2en/D6IYJpUrl0RUNEYOT0Q0YMXJYhDuJwZOGCxVJZUjqlL5xN4Py\nDlsDp1ncqcBiiF1CqMQ7sWH79nVtgVGainIgYck/hpzN53BvH4CCCFbv/IzS6JNt8HdirEqPnm/V\ni3Q2Mud7+2i/c/sUK4c2LWYpWRrR+oIYDGo0YFb1gbdcAGm0HPzBipUaA/Y49AFBJl38uoJNM569\nx3N1OOokCqOzKlUnzqvlkXqSgeLcB1KKkF6cdq+A1yepWrvJ7Sz2FQOwJhkVPwBEHtYWR43mfMho\nBpEk/1KUFqqeOHvz/wl4kPasp3sIOMGWH0RjxnSalE8Si+ClvRSy\n-----END CERTIFICATE-----\n-----BEGIN CERTIFICATE-----\nMIIDszCCApugAwIBAgIQIBkIGbgVxq210KxLJ+YA/TANBgkqhkiG9w0BAQsFADCBhDELMAkGA1UE\nBhMCQ04xFjAUBgNVBAoMDUFudCBGaW5hbmNpYWwxJTAjBgNVBAsMHENlcnRpZmljYXRpb24gQXV0\naG9yaXR5IHRlc3QxNjA0BgNVBAMMLUFudCBGaW5hbmNpYWwgQ2VydGlmaWNhdGlvbiBBdXRob3Jp\ndHkgUjEgdGVzdDAeFw0xOTA4MTkxMTE2MDBaFw0yNDA4MDExMTE2MDBaMIGRMQswCQYDVQQGEwJD\nTjEbMBkGA1UECgwSQW50IEZpbmFuY2lhbCB0ZXN0MSUwIwYDVQQLDBxDZXJ0aWZpY2F0aW9uIEF1\ndGhvcml0eSB0ZXN0MT4wPAYDVQQDDDVBbnQgRmluYW5jaWFsIENlcnRpZmljYXRpb24gQXV0aG9y\naXR5IENsYXNzIDIgUjEgdGVzdDCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAMh4FKYO\nZyRQHD6eFbPKZeSAnrfjfU7xmS9Yoozuu+iuqZlb6Z0SPLUqqTZAFZejOcmr07ln/pwZxluqplxC\n5+B48End4nclDMlT5HPrDr3W0frs6Xsa2ZNcyil/iKNB5MbGll8LRAxntsKvZZj6vUTMb705gYgm\nVUMILwi/ZxKTQqBtkT/kQQ5y6nOZsj7XI5rYdz6qqOROrpvS/d7iypdHOMIM9Iz9DlL1mrCykbBi\nt25y+gTeXmuisHUwqaRpwtCGK4BayCqxRGbNipe6W73EK9lBrrzNtTr9NaysesT/v+l25JHCL9tG\nwpNr1oWFzk4IHVOg0ORiQ6SUgxZUTYcCAwEAAaMSMBAwDgYDVR0PAQH/BAQDAgTwMA0GCSqGSIb3\nDQEBCwUAA4IBAQBWThEoIaQoBX2YeRY/I8gu6TYnFXtyuCljANnXnM38ft+ikhE5mMNgKmJYLHvT\nyWWWgwHoSAWEuml7EGbE/2AK2h3k0MdfiWLzdmpPCRG/RJHk6UB1pMHPilI+c0MVu16OPpKbg5Vf\nLTv7dsAB40AzKsvyYw88/Ezi1osTXo6QQwda7uefvudirtb8FcQM9R66cJxl3kt1FXbpYwheIm/p\nj1mq64swCoIYu4NrsUYtn6CV542DTQMI5QdXkn+PzUUly8F6kDp+KpMNd0avfWNL5+O++z+F5Szy\n1CPta1D7EQ/eYmMP+mOQ35oifWIoFCpN6qQVBS/Hob1J/UUyg7BW\n-----END CERTIFICATE-----\n");
// $alipayConfig->setRootCertContent("-----BEGIN CERTIFICATE-----\r\nMIIBszCCAVegAwIBAgIIaeL+wBcKxnswDAYIKoEcz1UBg3UFADAuMQswCQYDVQQG\r\nEwJDTjEOMAwGA1UECgwFTlJDQUMxDzANBgNVBAMMBlJPT1RDQTAeFw0xMjA3MTQw\r\nMzExNTlaFw00MjA3MDcwMzExNTlaMC4xCzAJBgNVBAYTAkNOMQ4wDAYDVQQKDAVO\r\nUkNBQzEPMA0GA1UEAwwGUk9PVENBMFkwEwYHKoZIzj0CAQYIKoEcz1UBgi0DQgAE\r\nMPCca6pmgcchsTf2UnBeL9rtp4nw+itk1Kzrmbnqo05lUwkwlWK+4OIrtFdAqnRT\r\nV7Q9v1htkv42TsIutzd126NdMFswHwYDVR0jBBgwFoAUTDKxl9kzG8SmBcHG5Yti\r\nW/CXdlgwDAYDVR0TBAUwAwEB/zALBgNVHQ8EBAMCAQYwHQYDVR0OBBYEFEwysZfZ\r\nMxvEpgXBxuWLYlvwl3ZYMAwGCCqBHM9VAYN1BQADSAAwRQIgG1bSLeOXp3oB8H7b\r\n53W+CKOPl2PknmWEq/lMhtn25HkCIQDaHDgWxWFtnCrBjH16/W3Ezn7/U/Vjo5xI\r\npDoiVhsLwg==\r\n-----END CERTIFICATE-----\r\n\r\n-----BEGIN CERTIFICATE-----\r\nMIIF0zCCA7ugAwIBAgIIH8+hjWpIDREwDQYJKoZIhvcNAQELBQAwejELMAkGA1UE\r\nBhMCQ04xFjAUBgNVBAoMDUFudCBGaW5hbmNpYWwxIDAeBgNVBAsMF0NlcnRpZmlj\r\nYXRpb24gQXV0aG9yaXR5MTEwLwYDVQQDDChBbnQgRmluYW5jaWFsIENlcnRpZmlj\r\nYXRpb24gQXV0aG9yaXR5IFIxMB4XDTE4MDMyMTEzNDg0MFoXDTM4MDIyODEzNDg0\r\nMFowejELMAkGA1UEBhMCQ04xFjAUBgNVBAoMDUFudCBGaW5hbmNpYWwxIDAeBgNV\r\nBAsMF0NlcnRpZmljYXRpb24gQXV0aG9yaXR5MTEwLwYDVQQDDChBbnQgRmluYW5j\r\naWFsIENlcnRpZmljYXRpb24gQXV0aG9yaXR5IFIxMIICIjANBgkqhkiG9w0BAQEF\r\nAAOCAg8AMIICCgKCAgEAtytTRcBNuur5h8xuxnlKJetT65cHGemGi8oD+beHFPTk\r\nrUTlFt9Xn7fAVGo6QSsPb9uGLpUFGEdGmbsQ2q9cV4P89qkH04VzIPwT7AywJdt2\r\nxAvMs+MgHFJzOYfL1QkdOOVO7NwKxH8IvlQgFabWomWk2Ei9WfUyxFjVO1LVh0Bp\r\ndRBeWLMkdudx0tl3+21t1apnReFNQ5nfX29xeSxIhesaMHDZFViO/DXDNW2BcTs6\r\nvSWKyJ4YIIIzStumD8K1xMsoaZBMDxg4itjWFaKRgNuPiIn4kjDY3kC66Sl/6yTl\r\nYUz8AybbEsICZzssdZh7jcNb1VRfk79lgAprm/Ktl+mgrU1gaMGP1OE25JCbqli1\r\nPbw/BpPynyP9+XulE+2mxFwTYhKAwpDIDKuYsFUXuo8t261pCovI1CXFzAQM2w7H\r\nDtA2nOXSW6q0jGDJ5+WauH+K8ZSvA6x4sFo4u0KNCx0ROTBpLif6GTngqo3sj+98\r\nSZiMNLFMQoQkjkdN5Q5g9N6CFZPVZ6QpO0JcIc7S1le/g9z5iBKnifrKxy0TQjtG\r\nPsDwc8ubPnRm/F82RReCoyNyx63indpgFfhN7+KxUIQ9cOwwTvemmor0A+ZQamRe\r\n9LMuiEfEaWUDK+6O0Gl8lO571uI5onYdN1VIgOmwFbe+D8TcuzVjIZ/zvHrAGUcC\r\nAwEAAaNdMFswCwYDVR0PBAQDAgEGMAwGA1UdEwQFMAMBAf8wHQYDVR0OBBYEFF90\r\ntATATwda6uWx2yKjh0GynOEBMB8GA1UdIwQYMBaAFF90tATATwda6uWx2yKjh0Gy\r\nnOEBMA0GCSqGSIb3DQEBCwUAA4ICAQCVYaOtqOLIpsrEikE5lb+UARNSFJg6tpkf\r\ntJ2U8QF/DejemEHx5IClQu6ajxjtu0Aie4/3UnIXop8nH/Q57l+Wyt9T7N2WPiNq\r\nJSlYKYbJpPF8LXbuKYG3BTFTdOVFIeRe2NUyYh/xs6bXGr4WKTXb3qBmzR02FSy3\r\nIODQw5Q6zpXj8prYqFHYsOvGCEc1CwJaSaYwRhTkFedJUxiyhyB5GQwoFfExCVHW\r\n05ZFCAVYFldCJvUzfzrWubN6wX0DD2dwultgmldOn/W/n8at52mpPNvIdbZb2F41\r\nT0YZeoWnCJrYXjq/32oc1cmifIHqySnyMnavi75DxPCdZsCOpSAT4j4lAQRGsfgI\r\nkkLPGQieMfNNkMCKh7qjwdXAVtdqhf0RVtFILH3OyEodlk1HYXqX5iE5wlaKzDop\r\nPKwf2Q3BErq1xChYGGVS+dEvyXc/2nIBlt7uLWKp4XFjqekKbaGaLJdjYP5b2s7N\r\n1dM0MXQ/f8XoXKBkJNzEiM3hfsU6DOREgMc1DIsFKxfuMwX3EkVQM1If8ghb6x5Y\r\njXayv+NLbidOSzk4vl5QwngO/JYFMkoc6i9LNwEaEtR9PhnrdubxmrtM+RjfBm02\r\n77q3dSWFESFQ4QxYWew4pHE0DpWbWy/iMIKQ6UZ5RLvB8GEcgt8ON7BBJeMc+Dyi\r\nkT9qhqn+lw==\r\n-----END CERTIFICATE-----\r\n\r\n-----BEGIN CERTIFICATE-----\r\nMIICiDCCAgygAwIBAgIIQX76UsB/30owDAYIKoZIzj0EAwMFADB6MQswCQYDVQQG\r\nEwJDTjEWMBQGA1UECgwNQW50IEZpbmFuY2lhbDEgMB4GA1UECwwXQ2VydGlmaWNh\r\ndGlvbiBBdXRob3JpdHkxMTAvBgNVBAMMKEFudCBGaW5hbmNpYWwgQ2VydGlmaWNh\r\ndGlvbiBBdXRob3JpdHkgRTEwHhcNMTkwNDI4MTYyMDQ0WhcNNDkwNDIwMTYyMDQ0\r\nWjB6MQswCQYDVQQGEwJDTjEWMBQGA1UECgwNQW50IEZpbmFuY2lhbDEgMB4GA1UE\r\nCwwXQ2VydGlmaWNhdGlvbiBBdXRob3JpdHkxMTAvBgNVBAMMKEFudCBGaW5hbmNp\r\nYWwgQ2VydGlmaWNhdGlvbiBBdXRob3JpdHkgRTEwdjAQBgcqhkjOPQIBBgUrgQQA\r\nIgNiAASCCRa94QI0vR5Up9Yr9HEupz6hSoyjySYqo7v837KnmjveUIUNiuC9pWAU\r\nWP3jwLX3HkzeiNdeg22a0IZPoSUCpasufiLAnfXh6NInLiWBrjLJXDSGaY7vaokt\r\nrpZvAdmjXTBbMAsGA1UdDwQEAwIBBjAMBgNVHRMEBTADAQH/MB0GA1UdDgQWBBRZ\r\n4ZTgDpksHL2qcpkFkxD2zVd16TAfBgNVHSMEGDAWgBRZ4ZTgDpksHL2qcpkFkxD2\r\nzVd16TAMBggqhkjOPQQDAwUAA2gAMGUCMQD4IoqT2hTUn0jt7oXLdMJ8q4vLp6sg\r\nwHfPiOr9gxreb+e6Oidwd2LDnC4OUqCWiF8CMAzwKs4SnDJYcMLf2vpkbuVE4dTH\r\nRglz+HGcTLWsFs4KxLsq7MuU+vJTBUeDJeDjdA==\r\n-----END CERTIFICATE-----\r\n\r\n-----BEGIN CERTIFICATE-----\r\nMIIDxTCCAq2gAwIBAgIUEMdk6dVgOEIS2cCP0Q43P90Ps5YwDQYJKoZIhvcNAQEF\r\nBQAwajELMAkGA1UEBhMCQ04xEzARBgNVBAoMCmlUcnVzQ2hpbmExHDAaBgNVBAsM\r\nE0NoaW5hIFRydXN0IE5ldHdvcmsxKDAmBgNVBAMMH2lUcnVzQ2hpbmEgQ2xhc3Mg\r\nMiBSb290IENBIC0gRzMwHhcNMTMwNDE4MDkzNjU2WhcNMzMwNDE4MDkzNjU2WjBq\r\nMQswCQYDVQQGEwJDTjETMBEGA1UECgwKaVRydXNDaGluYTEcMBoGA1UECwwTQ2hp\r\nbmEgVHJ1c3QgTmV0d29yazEoMCYGA1UEAwwfaVRydXNDaGluYSBDbGFzcyAyIFJv\r\nb3QgQ0EgLSBHMzCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAOPPShpV\r\nnJbMqqCw6Bz1kehnoPst9pkr0V9idOwU2oyS47/HjJXk9Rd5a9xfwkPO88trUpz5\r\n4GmmwspDXjVFu9L0eFaRuH3KMha1Ak01citbF7cQLJlS7XI+tpkTGHEY5pt3EsQg\r\nwykfZl/A1jrnSkspMS997r2Gim54cwz+mTMgDRhZsKK/lbOeBPpWtcFizjXYCqhw\r\nWktvQfZBYi6o4sHCshnOswi4yV1p+LuFcQ2ciYdWvULh1eZhLxHbGXyznYHi0dGN\r\nz+I9H8aXxqAQfHVhbdHNzi77hCxFjOy+hHrGsyzjrd2swVQ2iUWP8BfEQqGLqM1g\r\nKgWKYfcTGdbPB1MCAwEAAaNjMGEwHQYDVR0OBBYEFG/oAMxTVe7y0+408CTAK8hA\r\nuTyRMB8GA1UdIwQYMBaAFG/oAMxTVe7y0+408CTAK8hAuTyRMA8GA1UdEwEB/wQF\r\nMAMBAf8wDgYDVR0PAQH/BAQDAgEGMA0GCSqGSIb3DQEBBQUAA4IBAQBLnUTfW7hp\r\nemMbuUGCk7RBswzOT83bDM6824EkUnf+X0iKS95SUNGeeSWK2o/3ALJo5hi7GZr3\r\nU8eLaWAcYizfO99UXMRBPw5PRR+gXGEronGUugLpxsjuynoLQu8GQAeysSXKbN1I\r\nUugDo9u8igJORYA+5ms0s5sCUySqbQ2R5z/GoceyI9LdxIVa1RjVX8pYOj8JFwtn\r\nDJN3ftSFvNMYwRuILKuqUYSHc2GPYiHVflDh5nDymCMOQFcFG3WsEuB+EYQPFgIU\r\n1DHmdZcz7Llx8UOZXX2JupWCYzK1XhJb+r4hK5ncf/w8qGtYlmyJpxk3hr1TfUJX\r\nYf4Zr0fJsGuv\r\n-----END CERTIFICATE-----");
// $alipayClient = new AopCertClient($alipayConfig);
// $alipayClient->isCheckAlipayPublicCert = true;
// $request = new AlipayTradeWapPayRequest();
// $request->setBizContent("{".
// 	"\"out_trade_no\":\"70501111111S001111119\",".
// 	"\"total_amount\":\"9.00\",".
// 	"\"subject\":\"大乐透\",".
// 	"\"product_code\":\"QUICK_WAP_WAY\",".
// 	"\"seller_id\":\"2088102147948060\"".
// "}");
// $responseResult = $alipayClient->pageExecute($request);
// echo $responseResult;


class Alipay {
	public $https_verify_url = 'https://mapi.alipay.com/gateway.do?service=notify_verify&';
	public $http_verify_url = 'http://notify.alipay.com/trade/notify_query.do?';
	public $payment_type = '1';
	// public $sign_type = 'MD5';
	public $sign_type = 'RSA2';
	// public $input_charset = 'utf-8';
	public $input_charset = 'UTF-8';
	// public $alipay_gateway_new = 'https://mapi.alipay.com/gateway.do?';
	// public $alipay_gateway_new = 'https://openapi.alipay.com/gateway.do?';
	public $alipay_gateway_new = 'https://openapi-sandbox.dl.alipaydev.com/gateway.do?';
	public $transport = 'http';
	public $cacert;
	public $privateKey = "MIIEogIBAAKCAQEAlynnwONKjqYA7jLWBJ18yM7Nv0+Y09Zyj6p/+oBa9GbYum6T+5Belg/ZjjITifX7jRDe9BpIh/IauB1FGki1N0eDLMh7htLbmHYt3Lbccm2rjisaaWOGMwWWjH3+0C3GEn1pvS5FNmPg/98sdTb9p5CpE51K5SpZLVwAVPaUL048DZK9EnXggzdwhPk/Wa4i4/vC9sYWBsIe7tcsDclVJhfa23A3COtoqHCYkLXoTFADBjrgv5j2IoJTzYGsREXDUJiAjqOj1Kbhlc1vkHthCiw3Nyz/TlxeC63iJQZV1vNK12MqW6OnBBv/P4AFlk2qi/guziM146W3QHPcTYnk5wIDAQABAoIBACaTri4+kydmW/RuCsowusiwZjd9g74EC0Z4t6JhIVUf7g1d7OwVQt4++0FbrDrYCLNOa+eV0Y7IDWORLLJxfbW2zVYfb87PfvUgq8GY9RdKv65Pd7UPjg71TR9bhCzykYrkcJiz9zvTL3d9J+Zd+0vJEi0MRjHHpex6fycvqk+L215ZYT7pE3xfjEhK3sF76kwKu7PWFwP5wh0YaXzQnLpRbpliwGlcPLUo6dtOQAMtuTLGtR4HY2R2T/kB0dkCCXPsaoXqIXEh+Y5tnGXjjS3tJYEEPE6LpU/9b3QjGcfgTp+32KOeqMO8LBPA6CcH988DwjEcIkTl6Ap/SAR5wukCgYEA+g2WGB8AqsK5yr94eWvP3tSwnL5DFvE1juUBvFQ28BpR45m9ExxF1QhaIRW9bFjP8pTTCvjx2aDRL02mQTKwTAWM5x/AlHuhm6+K3YvWDXVa+RdiQfoan18715HiVxMGCOQsDFKkMduaeF2flS8YzQybA8S90NiIw0iogv9qrMsCgYEAmsI+nwnM4Q34r5XaDghG35Ld/N6PGye4pM+84EEX62//Uf71V/7CeWJRGvryMDlFX6VnKcgdTRdsiFK00VF5gmf95KyrQzeZrHJD73Dg2iXq1BQpvdpXg0J3tpRjIqywtonqSfUcOlRgCg8+xiaUt25CCr392zF347Dnw9d0YNUCgYBY++C/8LhyDB3F0uFyhDVTHOlEvkhtr6TZlxFJDccHJrahgiJQ3KzVJMW+JFhmaCyILQH1U6XtRldqt/1EEl++jfMYhKoprN1T4+JM+OhRncOkBPhIdlJnCKLpEdc0GWb6Xwh10irwOy/7SYXytvHidmvrqWXLHmN86yxcgbxahQKBgDOeJErhdu99vHu8LJ3PjuwVTWuBRBQXnJOEIohdzb+efHd55ZUzCOR5sXmhR9Rj1crAHXenInbLIE0b4OmMFk4zp1B1cy4ZRm1pM1WSvbylNv0DuKR1Rgkmy00fky1Gki5gM7/1PDQMXngce6CVz7aa1PZGRnystENChxsgKtX9AoGAaPaxyAvJo2HeW4qZVParvLCKovjX/7okFRtZhCsXb6EQnaWlT8dwNN/l7SgmPA7rCkc86oakKTWj6NJLZtDxrGyuuAqfcYICkWjx/3wvR1XLmbWg/HDM3sXHXpwGWmm+EAyDtuJ39sOHRGR7Tw/KDH4H7lNbcqtkfly2ICDOskU=";
	public $appId = "9021000131683276";
	public $encryptKey = "";
	public $format = "json";
	public $appCertContent = "-----BEGIN CERTIFICATE-----\nMIIDmTCCAoGgAwIBAgIQICMREqAaAsdT5z8tg70eCzANBgkqhkiG9w0BAQsFADCBkTELMAkGA1UE\nBhMCQ04xGzAZBgNVBAoMEkFudCBGaW5hbmNpYWwgdGVzdDElMCMGA1UECwwcQ2VydGlmaWNhdGlv\nbiBBdXRob3JpdHkgdGVzdDE+MDwGA1UEAww1QW50IEZpbmFuY2lhbCBDZXJ0aWZpY2F0aW9uIEF1\ndGhvcml0eSBDbGFzcyAyIFIxIHRlc3QwHhcNMjMxMTEyMDk0NTA5WhcNMjQxMTE2MDk0NTA5WjBr\nMQswCQYDVQQGEwJDTjEfMB0GA1UECgwWYml3bWhnNzEwM0BzYW5kYm94LmNvbTEPMA0GA1UECwwG\nQWxpcGF5MSowKAYDVQQDDCEyMDg4NzIxMDIxMzYxODIxLTkwMjEwMDAxMzE2ODMyNzYwggEiMA0G\nCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQCXKefA40qOpgDuMtYEnXzIzs2/T5jT1nKPqn/6gFr0\nZti6bpP7kF6WD9mOMhOJ9fuNEN70GkiH8hq4HUUaSLU3R4MsyHuG0tuYdi3cttxybauOKxppY4Yz\nBZaMff7QLcYSfWm9LkU2Y+D/3yx1Nv2nkKkTnUrlKlktXABU9pQvTjwNkr0SdeCDN3CE+T9ZriLj\n+8L2xhYGwh7u1ywNyVUmF9rbcDcI62iocJiQtehMUAMGOuC/mPYiglPNgaxERcNQmICOo6PUpuGV\nzW+Qe2EKLDc3LP9OXF4LreIlBlXW80rXYypbo6cEG/8/gAWWTaqL+C7OIzXjpbdAc9xNieTnAgMB\nAAGjEjAQMA4GA1UdDwEB/wQEAwIE8DANBgkqhkiG9w0BAQsFAAOCAQEAR4GWn0UsYoxKep9QdRhw\n4LeiEOe54ieHQrKqUEUktW7cQICa2pOXTsSbnCNCRsgLoOiRyr95oB3wIGdTCJUdCt56khON0oYD\nanyOstPUdFR13BGPomYh1JfqEfgHVwYSy1t4Og2PISu8AKgrwxWig0yg6OpECnsvn6kDqnGHSzZk\niSkADfIvulxZa5atmLUVaA7gVKGK1ZNA5jkZaOYaf4AR3zoX2L5o/NO/smDx1tRR2xg5wzwnBdKJ\nsASKeAh9ErWQB9ohgzGNFqms/3II8myQok/v2L2qE85OAHxQ7yw9GezEVQtPXY2kU/fXvuuJujt7\nDQw1iwhCT8Z72+3+wQ==\n-----END CERTIFICATE-----";
	public $alipayPublicCertContent = "-----BEGIN CERTIFICATE-----\nMIIDszCCApugAwIBAgIQICMRE+yZhjN/4DxVwvCa/TANBgkqhkiG9w0BAQsFADCBkTELMAkGA1UE\nBhMCQ04xGzAZBgNVBAoMEkFudCBGaW5hbmNpYWwgdGVzdDElMCMGA1UECwwcQ2VydGlmaWNhdGlv\nbiBBdXRob3JpdHkgdGVzdDE+MDwGA1UEAww1QW50IEZpbmFuY2lhbCBDZXJ0aWZpY2F0aW9uIEF1\ndGhvcml0eSBDbGFzcyAyIFIxIHRlc3QwHhcNMjMxMTEzMDI0NzA1WhcNMjQxMTEyMDI0NzA1WjCB\nhDELMAkGA1UEBhMCQ04xHzAdBgNVBAoMFmJpd21oZzcxMDNAc2FuZGJveC5jb20xDzANBgNVBAsM\nBkFsaXBheTFDMEEGA1UEAww65pSv5LuY5a6dKOS4reWbvSnnvZHnu5zmioDmnK/mnInpmZDlhazl\nj7gtMjA4ODcyMTAyMTM2MTgyMTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAJFk0vBR\nL5a00zAfYaMcGSzm//ddK5S5PaXTimp9I+FJsYr7NOH2iAaLg1uLIMriVKpvioi6UnLFK7uad7qA\nrcnvJWJOQy4mTe9p5m0Qr0H3X645OGrN5KqltDxnk4HY4/mUA/lUoO8uVsGuD8EK0cZ/siRLegj3\nopkexu7lAzuKbDpmhE5n/TzPMf4FiMdUgXKTnVW+OOr0AJ4K5UY2yHHDKhtwYAdtijQDii32Y0KU\n2guskiBNHDwuBdOySa2Tug6qJWLPanMxNSajHcjvxOl8iMTOhmiLFWR5ApSNtNsPEMiqPqO7La/A\nbiGS55IgJAjSdubrFc5nBNO5NVfBXPkCAwEAAaMSMBAwDgYDVR0PAQH/BAQDAgTwMA0GCSqGSIb3\nDQEBCwUAA4IBAQCv0/h0BhZ2en/D6IYJpUrl0RUNEYOT0Q0YMXJYhDuJwZOGCxVJZUjqlL5xN4Py\nDlsDp1ncqcBiiF1CqMQ7sWH79nVtgVGainIgYck/hpzN53BvH4CCCFbv/IzS6JNt8HdirEqPnm/V\ni3Q2Mud7+2i/c/sUK4c2LWYpWRrR+oIYDGo0YFb1gbdcAGm0HPzBipUaA/Y49AFBJl38uoJNM569\nx3N1OOokCqOzKlUnzqvlkXqSgeLcB1KKkF6cdq+A1yepWrvJ7Sz2FQOwJhkVPwBEHtYWR43mfMho\nBpEk/1KUFqqeOHvz/wl4kPasp3sIOMGWH0RjxnSalE8Si+ClvRSy\n-----END CERTIFICATE-----\n-----BEGIN CERTIFICATE-----\nMIIDszCCApugAwIBAgIQIBkIGbgVxq210KxLJ+YA/TANBgkqhkiG9w0BAQsFADCBhDELMAkGA1UE\nBhMCQ04xFjAUBgNVBAoMDUFudCBGaW5hbmNpYWwxJTAjBgNVBAsMHENlcnRpZmljYXRpb24gQXV0\naG9yaXR5IHRlc3QxNjA0BgNVBAMMLUFudCBGaW5hbmNpYWwgQ2VydGlmaWNhdGlvbiBBdXRob3Jp\ndHkgUjEgdGVzdDAeFw0xOTA4MTkxMTE2MDBaFw0yNDA4MDExMTE2MDBaMIGRMQswCQYDVQQGEwJD\nTjEbMBkGA1UECgwSQW50IEZpbmFuY2lhbCB0ZXN0MSUwIwYDVQQLDBxDZXJ0aWZpY2F0aW9uIEF1\ndGhvcml0eSB0ZXN0MT4wPAYDVQQDDDVBbnQgRmluYW5jaWFsIENlcnRpZmljYXRpb24gQXV0aG9y\naXR5IENsYXNzIDIgUjEgdGVzdDCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAMh4FKYO\nZyRQHD6eFbPKZeSAnrfjfU7xmS9Yoozuu+iuqZlb6Z0SPLUqqTZAFZejOcmr07ln/pwZxluqplxC\n5+B48End4nclDMlT5HPrDr3W0frs6Xsa2ZNcyil/iKNB5MbGll8LRAxntsKvZZj6vUTMb705gYgm\nVUMILwi/ZxKTQqBtkT/kQQ5y6nOZsj7XI5rYdz6qqOROrpvS/d7iypdHOMIM9Iz9DlL1mrCykbBi\nt25y+gTeXmuisHUwqaRpwtCGK4BayCqxRGbNipe6W73EK9lBrrzNtTr9NaysesT/v+l25JHCL9tG\nwpNr1oWFzk4IHVOg0ORiQ6SUgxZUTYcCAwEAAaMSMBAwDgYDVR0PAQH/BAQDAgTwMA0GCSqGSIb3\nDQEBCwUAA4IBAQBWThEoIaQoBX2YeRY/I8gu6TYnFXtyuCljANnXnM38ft+ikhE5mMNgKmJYLHvT\nyWWWgwHoSAWEuml7EGbE/2AK2h3k0MdfiWLzdmpPCRG/RJHk6UB1pMHPilI+c0MVu16OPpKbg5Vf\nLTv7dsAB40AzKsvyYw88/Ezi1osTXo6QQwda7uefvudirtb8FcQM9R66cJxl3kt1FXbpYwheIm/p\nj1mq64swCoIYu4NrsUYtn6CV542DTQMI5QdXkn+PzUUly8F6kDp+KpMNd0avfWNL5+O++z+F5Szy\n1CPta1D7EQ/eYmMP+mOQ35oifWIoFCpN6qQVBS/Hob1J/UUyg7BW\n-----END CERTIFICATE-----\n";
	public $rootCertContent = "-----BEGIN CERTIFICATE-----\r\nMIIBszCCAVegAwIBAgIIaeL+wBcKxnswDAYIKoEcz1UBg3UFADAuMQswCQYDVQQG\r\nEwJDTjEOMAwGA1UECgwFTlJDQUMxDzANBgNVBAMMBlJPT1RDQTAeFw0xMjA3MTQw\r\nMzExNTlaFw00MjA3MDcwMzExNTlaMC4xCzAJBgNVBAYTAkNOMQ4wDAYDVQQKDAVO\r\nUkNBQzEPMA0GA1UEAwwGUk9PVENBMFkwEwYHKoZIzj0CAQYIKoEcz1UBgi0DQgAE\r\nMPCca6pmgcchsTf2UnBeL9rtp4nw+itk1Kzrmbnqo05lUwkwlWK+4OIrtFdAqnRT\r\nV7Q9v1htkv42TsIutzd126NdMFswHwYDVR0jBBgwFoAUTDKxl9kzG8SmBcHG5Yti\r\nW/CXdlgwDAYDVR0TBAUwAwEB/zALBgNVHQ8EBAMCAQYwHQYDVR0OBBYEFEwysZfZ\r\nMxvEpgXBxuWLYlvwl3ZYMAwGCCqBHM9VAYN1BQADSAAwRQIgG1bSLeOXp3oB8H7b\r\n53W+CKOPl2PknmWEq/lMhtn25HkCIQDaHDgWxWFtnCrBjH16/W3Ezn7/U/Vjo5xI\r\npDoiVhsLwg==\r\n-----END CERTIFICATE-----\r\n\r\n-----BEGIN CERTIFICATE-----\r\nMIIF0zCCA7ugAwIBAgIIH8+hjWpIDREwDQYJKoZIhvcNAQELBQAwejELMAkGA1UE\r\nBhMCQ04xFjAUBgNVBAoMDUFudCBGaW5hbmNpYWwxIDAeBgNVBAsMF0NlcnRpZmlj\r\nYXRpb24gQXV0aG9yaXR5MTEwLwYDVQQDDChBbnQgRmluYW5jaWFsIENlcnRpZmlj\r\nYXRpb24gQXV0aG9yaXR5IFIxMB4XDTE4MDMyMTEzNDg0MFoXDTM4MDIyODEzNDg0\r\nMFowejELMAkGA1UEBhMCQ04xFjAUBgNVBAoMDUFudCBGaW5hbmNpYWwxIDAeBgNV\r\nBAsMF0NlcnRpZmljYXRpb24gQXV0aG9yaXR5MTEwLwYDVQQDDChBbnQgRmluYW5j\r\naWFsIENlcnRpZmljYXRpb24gQXV0aG9yaXR5IFIxMIICIjANBgkqhkiG9w0BAQEF\r\nAAOCAg8AMIICCgKCAgEAtytTRcBNuur5h8xuxnlKJetT65cHGemGi8oD+beHFPTk\r\nrUTlFt9Xn7fAVGo6QSsPb9uGLpUFGEdGmbsQ2q9cV4P89qkH04VzIPwT7AywJdt2\r\nxAvMs+MgHFJzOYfL1QkdOOVO7NwKxH8IvlQgFabWomWk2Ei9WfUyxFjVO1LVh0Bp\r\ndRBeWLMkdudx0tl3+21t1apnReFNQ5nfX29xeSxIhesaMHDZFViO/DXDNW2BcTs6\r\nvSWKyJ4YIIIzStumD8K1xMsoaZBMDxg4itjWFaKRgNuPiIn4kjDY3kC66Sl/6yTl\r\nYUz8AybbEsICZzssdZh7jcNb1VRfk79lgAprm/Ktl+mgrU1gaMGP1OE25JCbqli1\r\nPbw/BpPynyP9+XulE+2mxFwTYhKAwpDIDKuYsFUXuo8t261pCovI1CXFzAQM2w7H\r\nDtA2nOXSW6q0jGDJ5+WauH+K8ZSvA6x4sFo4u0KNCx0ROTBpLif6GTngqo3sj+98\r\nSZiMNLFMQoQkjkdN5Q5g9N6CFZPVZ6QpO0JcIc7S1le/g9z5iBKnifrKxy0TQjtG\r\nPsDwc8ubPnRm/F82RReCoyNyx63indpgFfhN7+KxUIQ9cOwwTvemmor0A+ZQamRe\r\n9LMuiEfEaWUDK+6O0Gl8lO571uI5onYdN1VIgOmwFbe+D8TcuzVjIZ/zvHrAGUcC\r\nAwEAAaNdMFswCwYDVR0PBAQDAgEGMAwGA1UdEwQFMAMBAf8wHQYDVR0OBBYEFF90\r\ntATATwda6uWx2yKjh0GynOEBMB8GA1UdIwQYMBaAFF90tATATwda6uWx2yKjh0Gy\r\nnOEBMA0GCSqGSIb3DQEBCwUAA4ICAQCVYaOtqOLIpsrEikE5lb+UARNSFJg6tpkf\r\ntJ2U8QF/DejemEHx5IClQu6ajxjtu0Aie4/3UnIXop8nH/Q57l+Wyt9T7N2WPiNq\r\nJSlYKYbJpPF8LXbuKYG3BTFTdOVFIeRe2NUyYh/xs6bXGr4WKTXb3qBmzR02FSy3\r\nIODQw5Q6zpXj8prYqFHYsOvGCEc1CwJaSaYwRhTkFedJUxiyhyB5GQwoFfExCVHW\r\n05ZFCAVYFldCJvUzfzrWubN6wX0DD2dwultgmldOn/W/n8at52mpPNvIdbZb2F41\r\nT0YZeoWnCJrYXjq/32oc1cmifIHqySnyMnavi75DxPCdZsCOpSAT4j4lAQRGsfgI\r\nkkLPGQieMfNNkMCKh7qjwdXAVtdqhf0RVtFILH3OyEodlk1HYXqX5iE5wlaKzDop\r\nPKwf2Q3BErq1xChYGGVS+dEvyXc/2nIBlt7uLWKp4XFjqekKbaGaLJdjYP5b2s7N\r\n1dM0MXQ/f8XoXKBkJNzEiM3hfsU6DOREgMc1DIsFKxfuMwX3EkVQM1If8ghb6x5Y\r\njXayv+NLbidOSzk4vl5QwngO/JYFMkoc6i9LNwEaEtR9PhnrdubxmrtM+RjfBm02\r\n77q3dSWFESFQ4QxYWew4pHE0DpWbWy/iMIKQ6UZ5RLvB8GEcgt8ON7BBJeMc+Dyi\r\nkT9qhqn+lw==\r\n-----END CERTIFICATE-----\r\n\r\n-----BEGIN CERTIFICATE-----\r\nMIICiDCCAgygAwIBAgIIQX76UsB/30owDAYIKoZIzj0EAwMFADB6MQswCQYDVQQG\r\nEwJDTjEWMBQGA1UECgwNQW50IEZpbmFuY2lhbDEgMB4GA1UECwwXQ2VydGlmaWNh\r\ndGlvbiBBdXRob3JpdHkxMTAvBgNVBAMMKEFudCBGaW5hbmNpYWwgQ2VydGlmaWNh\r\ndGlvbiBBdXRob3JpdHkgRTEwHhcNMTkwNDI4MTYyMDQ0WhcNNDkwNDIwMTYyMDQ0\r\nWjB6MQswCQYDVQQGEwJDTjEWMBQGA1UECgwNQW50IEZpbmFuY2lhbDEgMB4GA1UE\r\nCwwXQ2VydGlmaWNhdGlvbiBBdXRob3JpdHkxMTAvBgNVBAMMKEFudCBGaW5hbmNp\r\nYWwgQ2VydGlmaWNhdGlvbiBBdXRob3JpdHkgRTEwdjAQBgcqhkjOPQIBBgUrgQQA\r\nIgNiAASCCRa94QI0vR5Up9Yr9HEupz6hSoyjySYqo7v837KnmjveUIUNiuC9pWAU\r\nWP3jwLX3HkzeiNdeg22a0IZPoSUCpasufiLAnfXh6NInLiWBrjLJXDSGaY7vaokt\r\nrpZvAdmjXTBbMAsGA1UdDwQEAwIBBjAMBgNVHRMEBTADAQH/MB0GA1UdDgQWBBRZ\r\n4ZTgDpksHL2qcpkFkxD2zVd16TAfBgNVHSMEGDAWgBRZ4ZTgDpksHL2qcpkFkxD2\r\nzVd16TAMBggqhkjOPQQDAwUAA2gAMGUCMQD4IoqT2hTUn0jt7oXLdMJ8q4vLp6sg\r\nwHfPiOr9gxreb+e6Oidwd2LDnC4OUqCWiF8CMAzwKs4SnDJYcMLf2vpkbuVE4dTH\r\nRglz+HGcTLWsFs4KxLsq7MuU+vJTBUeDJeDjdA==\r\n-----END CERTIFICATE-----\r\n\r\n-----BEGIN CERTIFICATE-----\r\nMIIDxTCCAq2gAwIBAgIUEMdk6dVgOEIS2cCP0Q43P90Ps5YwDQYJKoZIhvcNAQEF\r\nBQAwajELMAkGA1UEBhMCQ04xEzARBgNVBAoMCmlUcnVzQ2hpbmExHDAaBgNVBAsM\r\nE0NoaW5hIFRydXN0IE5ldHdvcmsxKDAmBgNVBAMMH2lUcnVzQ2hpbmEgQ2xhc3Mg\r\nMiBSb290IENBIC0gRzMwHhcNMTMwNDE4MDkzNjU2WhcNMzMwNDE4MDkzNjU2WjBq\r\nMQswCQYDVQQGEwJDTjETMBEGA1UECgwKaVRydXNDaGluYTEcMBoGA1UECwwTQ2hp\r\nbmEgVHJ1c3QgTmV0d29yazEoMCYGA1UEAwwfaVRydXNDaGluYSBDbGFzcyAyIFJv\r\nb3QgQ0EgLSBHMzCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAOPPShpV\r\nnJbMqqCw6Bz1kehnoPst9pkr0V9idOwU2oyS47/HjJXk9Rd5a9xfwkPO88trUpz5\r\n4GmmwspDXjVFu9L0eFaRuH3KMha1Ak01citbF7cQLJlS7XI+tpkTGHEY5pt3EsQg\r\nwykfZl/A1jrnSkspMS997r2Gim54cwz+mTMgDRhZsKK/lbOeBPpWtcFizjXYCqhw\r\nWktvQfZBYi6o4sHCshnOswi4yV1p+LuFcQ2ciYdWvULh1eZhLxHbGXyznYHi0dGN\r\nz+I9H8aXxqAQfHVhbdHNzi77hCxFjOy+hHrGsyzjrd2swVQ2iUWP8BfEQqGLqM1g\r\nKgWKYfcTGdbPB1MCAwEAAaNjMGEwHQYDVR0OBBYEFG/oAMxTVe7y0+408CTAK8hA\r\nuTyRMB8GA1UdIwQYMBaAFG/oAMxTVe7y0+408CTAK8hAuTyRMA8GA1UdEwEB/wQF\r\nMAMBAf8wDgYDVR0PAQH/BAQDAgEGMA0GCSqGSIb3DQEBBQUAA4IBAQBLnUTfW7hp\r\nemMbuUGCk7RBswzOT83bDM6824EkUnf+X0iKS95SUNGeeSWK2o/3ALJo5hi7GZr3\r\nU8eLaWAcYizfO99UXMRBPw5PRR+gXGEronGUugLpxsjuynoLQu8GQAeysSXKbN1I\r\nUugDo9u8igJORYA+5ms0s5sCUySqbQ2R5z/GoceyI9LdxIVa1RjVX8pYOj8JFwtn\r\nDJN3ftSFvNMYwRuILKuqUYSHc2GPYiHVflDh5nDymCMOQFcFG3WsEuB+EYQPFgIU\r\n1DHmdZcz7Llx8UOZXX2JupWCYzK1XhJb+r4hK5ncf/w8qGtYlmyJpxk3hr1TfUJX\r\nYf4Zr0fJsGuv\r\n-----END CERTIFICATE-----";
	
	var $alipay_config;

	

	function __construct($alipay_config){
		$this->alipay_config = $alipay_config;
		$this->cacert = __DIR__.'\\cacert.pem';

		//latest alipay params
		// $this->name = 'alipay';
		// $this->tab = 'payments_gateways';
		// $this->version = '1.0.0';
		// $this->author = 'liufuwen';
		// $this->controllers = array('payment', 'validation');
		// $this->is_eu_compatible = 1;

		// $this->currencies = true;
		// $this->currencies_mode = 'checkbox';

		// $config = Configuration::getMultiple(array('APP_ID', 'MERCHANT_PRIVATE_KEY', 'NOTIFY_URL','RETURN_URL','CHARSET','SIGN_TYPE','GATEWAYURL','ALIPAY_PUBLIC_KEY'));
		// if (!empty($config['APP_ID']))
		// 	$this->app_id = $config['APP_ID'];
		// if (!empty($config['MERCHANT_PRIVATE_KEY']))
		// 	$this->merchant_private_key = $config['MERCHANT_PRIVATE_KEY'];
		// if (!empty($config['NOTIFY_URL']))
		// 	$this->notify_url = $config['NOTIFY_URL'];
		// $this->return_url = $config['RETURN_URL'];
		// $this->charset = $config['CHARSET'];
		// $this->sign_type = $config['SIGN_TYPE'];
		// $this->gatewayUrl = $config['GATEWAYURL'];
		// $this->alipay_public_key = $config['ALIPAY_PUBLIC_KEY'];
		
		// $this->bootstrap = true;
		// parent::__construct();

		// $this->displayName = $this->l('Alipay');
		// $this->description = $this->l('Accept payments for your products via Alipay transfer.');
		// $this->confirmUninstall = $this->l('Are you sure about removing these details?');
		// if (!isset($config))
		// 	$this->warning = $this->l('Account configInfo must be configured before using this module.');
		// if (!count(Currency::checkPaymentCurrencies($this->id)))
		// 	$this->warning = $this->l('No currency has been set for this module.');


	//latest version of Alipay config 

	/** 初始化 **/
	// $aop = new AopCertClient;

	// /** 支付宝网关 **/
	// $aop->gatewayUrl = "https://openapi.alipay.com/gateway.do";

	// /** 应用id,如何获取请参考：https://opensupport.alipay.com/support/helpcenter/190/201602493024 **/
	// $aop->appId = "";

	// /** 密钥格式为pkcs1，如何获取私钥请参考：https://opensupport.alipay.com/support/helpcenter/207/201602469554  **/
	// $aop->rsaPrivateKey = '';

	// /** 应用公钥证书路径，下载后保存位置的绝对路径  **/
	// $appCertPath = "";

	// /** 支付宝公钥证书路径，下载后保存位置的绝对路径 **/
	// $alipayCertPath = "";

	// /** 支付宝公钥证书路径，下载后保存位置的绝对路径 **/
	// $rootCertPath = "";

	// /** 设置签名类型 **/
	// $aop->signType= "RSA2";

	// /** 设置请求格式，固定值json **/
	// $aop->format = "json";

	// /** 设置编码格式 **/
	// $aop->charset= "utf-8";

	// /** 调用getPublicKey从支付宝公钥证书中提取公钥 **/
	// $aop->alipayrsaPublicKey = $aop->getPublicKey($alipayCertPath);

	// /** 是否校验自动下载的支付宝公钥证书，如果开启校验要保证支付宝根证书在有效期内 **/
	// $aop->isCheckAlipayPublicCert = true;

	// /** 调用getCertSN获取证书序列号 **/
	// $aop->appCertSN = $aop->getCertSN($appCertPath);

	// /** 调用getRootCertSN获取支付宝根证书序列号 **/
	// $aop->alipayRootCertSN = $aop->getRootCertSN($rootCertPath);

	// /** 实例化具体API对应的request类，类名称和接口名称对应，当前调用接口名称：alipay.trade.page.pay **/
	// $request = new  AlipayTradePagePayRequest ();

	// /** 设置业务参数 **/
	// $request->setBizContent("{" .
	// 	"\"out_trade_no\":\"商户订单号,商户自定义，需保证在商户端不重复，如：20200612000001\"," .
	// 	"\"product_code\":\"FAST_INSTANT_TRADE_PAY\"," .//销售产品码,固定值
	// 	"\"total_amount\":\"0.01\"," .//订单金额
	// 	"\"subject\":\"订单标题\"," .
	// 	/** 业务扩展参数 **/
	// //  "\"extend_params\":{" .
	// 			/** 系统商编号，填写服务商的PID用于获取返佣，返佣参数传值前提：传值账号需要签约返佣协议，用于isv商户。 **/
	// 			//"\"sys_service_provider_id\":\"2088511833207846\"," .
				
	// 			/** 花呗分期参数传值前提：必须有该接口花呗收款准入条件，且需签约花呗分期 **/
	// 			/** 指定可选期数，只支持3/6/12期，还款期数越长手续费越高 **/
	// 			// "\"hb_fq_num\":\"3\"," .
						
	// 			/** 指定花呗分期手续费承担方式，手续费可以由用户全承担（该值为0），也可以商户全承担（该值为100），但不可以共同承担，即不可取0和100外的其他值。 **/
	// 			//"\"hb_fq_seller_percent\":\"100\"" .
	// //  "}," .
							
	// 	/** 订单描述 **/                    
	// 	"\"body\":\"订单描述\"" .
	// "}");

	// /**注：支付结果以异步通知为准，不能以同步返回为准，因为如果实际支付成功，但因为外力因素，如断网、断电等导致页面没有跳转，则无法接收到同步通知；**/
	// /** 支付完成的跳转地址,用于用户视觉感知支付已成功，传值外网可以访问的地址，如果同步未跳转可参考该文档进行确认：https://opensupport.alipay.com/support/helpcenter/193/201602474937 **/
	// $request->setReturnUrl("");

	// /** 异步通知地址，以http或者https开头的，商户外网可以post访问的异步地址，用于接收支付宝返回的支付结果，如果未收到该通知可参考该文档进行确认：https://opensupport.alipay.com/support/helpcenter/193/201602475759 **/
	// $request->setNotifyUrl("");

	// /** 调用SDK生成form表单 **/
	// $result = $aop->pageExecute ($request); 

	}
	
	public function buildRequestPara($para_temp) {
		$temp = array(
		    'payment_type' => $this->payment_type,
			'sign_type' => $this->sign_type,
			// '_input_charset' => $this->input_charset,
			'charset' => $this->input_charset,
			'service' => $this->alipay_config['service'],
			'partner' => $this->alipay_config['partner'],
			'notify_url' => $this->alipay_config['notify_url'],
			'return_url' => $this->alipay_config['return_url'],
			'seller_email' => $this->alipay_config['seller_email'],
			'private_key' => $this->privateKey,
			'app_id' => $this->appId,
			'format' => $this->format,
		);	
		$para_temp = array_merge($temp, $para_temp);
		$para_filter = $this->paraFilter($para_temp);

		$para_sort = $this->argSort($para_filter);

		$mysign = $this->buildRequestMysign($para_sort);
		
		$para_sort['sign'] = $mysign;
		$para_sort['sign_type'] = strtoupper(trim($this->sign_type));
		
		return $para_sort;
	}
	
	public function buildRequestMysign($para_sort) {
	
		$prestr = $this->createLinkstring($para_sort);
			
		$mysign = "";
		switch (strtoupper(trim($this->sign_type))) {
			case "MD5" :
				$mysign = $this->md5Sign($prestr, $this->alipay_config['key']);
				break;
			default :
				$mysign = "";
		}
		
		return $mysign;
	}
	
	function verifyNotify(){
		if(empty($_POST)) {//判断POST来的数组是否为空
			return false;
		}
		else {
			//生成签名结果
			$isSign = $this->getSignVeryfy($_POST, $_POST["sign"]);
			//获取支付宝远程服务器ATN结果（验证是否是支付宝发来的消息）
			$responseTxt = 'true';
			if (! empty($_POST["notify_id"])) {$responseTxt = $this->getResponse($_POST["notify_id"]);}
			if (preg_match("/true$/i",$responseTxt) && $isSign) {
				return true;
			} else {
				return false;
			}
		}
	}

	function verifyReturn(){
		if(empty($_GET)) {//判断POST来的数组是否为空
			return false;
		}
		else {
			//生成签名结果
			$isSign = $this->getSignVeryfy($_GET, $_GET["sign"]);
			//获取支付宝远程服务器ATN结果（验证是否是支付宝发来的消息）
			$responseTxt = 'true'; 
			if (! empty($_GET["notify_id"])) {$responseTxt = $this->getResponse($_GET["notify_id"]);}

			if (preg_match("/true$/i",$responseTxt) && $isSign) {
				return true;
			} else {
				return false;
			}
		}
	}

	function getSignVeryfy($para_temp, $sign) {
		//除去待签名参数数组中的空值和签名参数
		$para_filter = $this->paraFilter($para_temp);

		//对待签名参数数组排序
		$para_sort = $this->argSort($para_filter);

		//把数组所有元素，按照“参数=参数值”的模式用“&”字符拼接成字符串
		$prestr = $this->createLinkstring($para_sort);
		$isSgin = false;
		switch (strtoupper(trim($this->sign_type))) {
		case "MD5" :
			$isSgin = $this->md5Verify($prestr, $sign, $this->alipay_config['key']);
			break;
		default :
			$isSgin = false;
		}

		return $isSgin;
	}

	function getResponse($notify_id) {
		$transport = strtolower(trim($this->transport));
		$partner = trim($this->alipay_config['partner']);
		$veryfy_url = '';
		if($this->transport == 'https') {
			$veryfy_url = $this->https_verify_url;
		}
		else {
			$veryfy_url = $this->http_verify_url;
		}
		$veryfy_url = $veryfy_url."partner=" . $partner . "&notify_id=" . $notify_id;
		$responseTxt = $this->getHttpResponseGET($veryfy_url, $this->cacert);

		return $responseTxt;
	}

	function createLinkstring($para) {
		$arg  = "";
		while (list ($key, $val) = each ($para)) {
			$arg.=$key."=".$val."&";
		}
		//去掉最后一个&字符
		$arg = substr($arg,0,count($arg)-2);

		//如果存在转义字符，那么去掉转义
		if(get_magic_quotes_gpc()){$arg = stripslashes($arg);}

		return $arg;
	}

	function createLinkstringUrlencode($para) {
		$arg  = "";
		while (list ($key, $val) = each ($para)) {
			$arg.=$key."=".urlencode($val)."&";
		}
		//去掉最后一个&字符
		$arg = substr($arg,0,count($arg)-2);

		//如果存在转义字符，那么去掉转义
		if(get_magic_quotes_gpc()){$arg = stripslashes($arg);}

		return $arg;
	}

	function paraFilter($para) {
		$para_filter = array();
		while (list ($key, $val) = each ($para)) {
			if($key == "sign" || $key == "sign_type" || $val == "" || $key == 'module' || $key == 'controller' || $key == 'fc')continue;
			else	$para_filter[$key] = $para[$key];
		}
		return $para_filter;
	}

	function argSort($para) {
		ksort($para);
		reset($para);
		return $para;
	}

	function getHttpResponsePOST($url, $cacert_url, $para, $input_charset = '') {

		if (trim($input_charset) != '') {
			$url = $url."_input_charset=".$input_charset;
		}
		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);//SSL证书认证
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);//严格认证
		curl_setopt($curl, CURLOPT_CAINFO,$cacert_url);//证书地址
		curl_setopt($curl, CURLOPT_HEADER, 0 ); // 过滤HTTP头
		curl_setopt($curl,CURLOPT_RETURNTRANSFER, 1);// 显示输出结果
		curl_setopt($curl,CURLOPT_POST,true); // post传输数据
		curl_setopt($curl,CURLOPT_POSTFIELDS,$para);// post传输数据
		$responseText = curl_exec($curl);
		//var_dump( curl_error($curl) );//如果执行curl过程中出现异常，可打开此开关，以便查看异常内容
		curl_close($curl);

		return $responseText;
	}

	function getHttpResponseGET($url,$cacert_url) {
		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_HEADER, 0 ); // 过滤HTTP头
		curl_setopt($curl,CURLOPT_RETURNTRANSFER, 1);// 显示输出结果
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);//SSL证书认证
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);//严格认证
		curl_setopt($curl, CURLOPT_CAINFO,$cacert_url);//证书地址
		$responseText = curl_exec($curl);
		//var_dump( curl_error($curl) );//如果执行curl过程中出现异常，可打开此开关，以便查看异常内容
		curl_close($curl);

		return $responseText;
	}

	function md5Sign($prestr, $key) {
		$prestr = $prestr . $key;
		return md5($prestr);
	}

	function md5Verify($prestr, $sign, $key) {
		$prestr = $prestr . $key;
		$mysgin = md5($prestr);

		if($mysgin == $sign) {
			return true;
		}
		else {
			return false;
		}
	}
}
?>
