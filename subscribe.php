<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html> 
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css2?family=Cardo:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet" />
    <title>Dorsingio | You are subscribed to the newsletter!</title>
    <meta property="og:title" content="Dorsingio | You are subscribed to the newsletter!" />
    <meta property="og:image" content="logo.svg" />
    
    <meta property="og:description" content="Dorsingio | You are subscribed to the newsletter!" />
    <meta name="description" content="Dorsingio | You are subscribed to the newsletter!" />
    <link rel="stylesheet" href="interface/css/slick.css" />
    <link rel="stylesheet" href="interface/css/slick-theme.css" />
    <link rel="stylesheet" href="interface/css/bootstrap.min.css" />
    <script src="interface/js/bootstrap.min.js"></script>
    <script src="interface/js/jquery-3.7.1.min.js"></script>
    <script src="interface/js/slick.min.js"></script>

    

    <link rel="shortcut icon" href="logo.png" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Fuzzy+Bubbles:wght@400;700&display=swap" rel="stylesheet" />
    <style>

      body {
          width: 100%;
          direction: ltr;
          font-family: 'Chakra Petch', sans-serif !important;
          font-size: 16px;
          margin: 0;
          padding: 0;
          overflow-x: hidden;
      }

      :root {
        --m-col-1: #f17fc6;
        --m-col-2: #aa68ec;
        --m-col-3: #4dfb85;
        --m-col-4: #fa8893;
        --m-col-5: #9771f9;
      }

      h2 {
        text-align: center;
        width: 100%;
        font-size: 33px;
        font-weight: 600;
      }
      .main-For-pad {
        padding: 89px 0px;
      }
      .content-block p{
        margin-bottom: 10px;
        text-indent: 3ch;
      }
      .content-block h2{
          font-weight: 600;
          text-align: center;
          margin-bottom:  28px;
      }
 
      .content-block table, .content-block a{
          word-break: break-word;
          color: inherit;
      }

      .btn-1 {
        text-decoration: none;
        display: inline-block;
        transition: all 0.2s ease-in;
        position: relative;
        overflow: hidden;
        z-index: 1;
        color: #090909;
        padding: 0.7em 1.7em;
        cursor: pointer;
        font-size: 18px;
        border-radius: 0.5em;
        background: #e8e8e8;
        border: 1px solid #e8e8e8;
        box-shadow: 6px 6px 12px #c5c5c5, -6px -6px 12px #ffffff;
      }

      .btn-1:active {
        color: #666;
        box-shadow: inset 4px 4px 12px #c5c5c5, inset -4px -4px 12px #ffffff;
      }

      .btn-1:before {
        content: "";
        position: absolute;
        left: 50%;
        transform: translateX(-50%) scaleY(1) scaleX(1.25);
        top: 100%;
        width: 140%;
        height: 180%;
        background-color: rgba(0, 0, 0, 0.05);
        border-radius: 50%;
        display: block;
        transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
        z-index: -1;
      }

      .btn-1:after {
        content: "";
        position: absolute;
        left: 55%;
        transform: translateX(-50%) scaleY(1) scaleX(1.45);
        top: 180%;
        width: 160%;
        height: 190%;
        background-color: var(--m-col-2);
        border-radius: 50%;
        display: block;
        transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
        z-index: -1;
      }

      .btn-1:hover {
        color: #ffffff;
        border: 1px solid var(--m-col-2);
      }

      .btn-1:hover:before {
        top: -35%;
        background-color: var(--m-col-2);
        transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
      }

      .btn-1:hover:after {
        top: -45%;
        background-color: var(--m-col-2);
        transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
      }

      .btn-2 {
        display: inline-block;
        width: auto;
        text-decoration: none;
        position: relative;
        padding: 16px 20px;
        border-radius: 7px;
        border: 1px solid var(--m-col-2);
        font-size: 14px;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 2px;
        background: transparent;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 0 0 0 transparent;
        -webkit-transition: all 0.2s ease-in;
        -moz-transition: all 0.2s ease-in;
        transition: all 0.2s ease-in;
      }

      .btn-2:hover {
        color: white;
        background: var(--m-col-2);
        box-shadow: 0 0 30px 5px var(--m-col-2);
        -webkit-transition: all 0.2s ease-out;
        -moz-transition: all 0.2s ease-out;
        transition: all 0.2s ease-out;
      }

      .btn-2:hover::before {
        -webkit-animation: sh02 0.5s 0s linear;
        -moz-animation: sh02 0.5s 0s linear;
        animation: sh02 0.5s 0s linear;
      }

      .btn-2::before {
        content: '';
        display: block;
        width: 0px;
        height: 86%;
        position: absolute;
        top: 7%;
        left: 0%;
        opacity: 0;
        background: #fff;
        box-shadow: 0 0 50px 30px #fff;
        -webkit-transform: skewX(-20deg);
        -moz-transform: skewX(-20deg);
        -ms-transform: skewX(-20deg);
        -o-transform: skewX(-20deg);
        transform: skewX(-20deg);
      }

      @keyframes sh02 {
        from {
          opacity: 0;
          left: 0%;
        }

        50% {
          opacity: 1;
        }

        to {
          opacity: 0;
          left: 100%;
        }
      }

      .btn-2:active {
        box-shadow: 0 0 0 0 transparent;
        -webkit-transition: box-shadow 0.2s ease-in;
        -moz-transition: box-shadow 0.2s ease-in;
        transition: box-shadow 0.2s ease-in;
      }

      .btn-3 {
        font-size: 18px;
        letter-spacing: 2px;
        text-transform: uppercase;
        display: inline-block;
        text-align: center;
        padding: 0.7em 2em;
        border: 3px solid var(--m-col-2);
        border-radius: 2px;
        position: relative;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.1);
        color: var(--m-col-2);
        text-decoration: none;
        transition: 0.3s ease all;
        z-index: 1;
      }

      .btn-3:before {
        transition: 0.5s all ease;
        position: absolute;
        top: 0;
        left: 50%;
        right: 50%;
        bottom: 0;
        opacity: 0;
        content: '';
        background-color: var(--m-col-2);
        z-index: -1;
      }

      .btn-3:hover, .btn-3:focus {
        color: white;
      }

      .btn-3:hover:before, .btn-3:focus:before {
        transition: 0.5s all ease;
        left: 0;
        right: 0;
        opacity: 1;
      }

      .btn-3:active {
        transform: scale(0.9);
      }

      .btn-4 {
        display: inline-block;
        color: white;
        text-decoration: none;
        cursor: pointer;
        padding: 10px 20px;
        border-radius: 15px;
        background-color: gray;
        font-size: 25px;
        border: 2px solid black;
        transition: all 0.5s;
      }
      .btn-4:hover {
        color: white;
        background-color: var(--m-col-2);
        box-shadow: 0px 0px 15px var(--m-col-2);
        transform: scale(0.9);
      }

      .btn-5 {
        display: inline-block;
        text-decoration: none;
        border-radius: 8px;
        border: 1px solid transparent;
        padding: 0.6em 1.2em;
        font-size: 1em;
        font-weight: 600;
        font-family: inherit;
        background-color: #1a1a1a;
        cursor: pointer;
        color: white !important;
        transition: 0.2s;
      }

      .btn-5:hover {
        box-shadow: 0px 0px 17px -4px var(--m-col-2);
        border-color: var(--m-col-2);
        color: #f7f5ff;
        background-color: #2e2546;
      }

      .btn-5:active {
        box-shadow: 0px 0px 17px -7px var(--m-col-2);
        border-color: var(--m-col-2);
        transform: scale(0.95);
      }

      .main-header {
        position: relative;
        padding: 0;
        width: 100%;
        overflow-x: hidden;
      }

      .head-box {
        padding: 0;
      }

      .logo-and-menu {
        position: absolute;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        padding: 28px 0;
      }

      .logo-and-name {
        display: flex;
      }

      .logo {
        height: auto;
        margin: auto 0;
        width: 50px;
      }

      .logo img {
        width: 100%;
      }

      .name {
        height: auto;
        margin: auto 0;
        color: white;
        padding-left: 10px;
        font-size: 25px;
      }

      .main-menu-list {
        text-align: center;
        display: flex;
      }

      .nav-li {
        transition: 0.5s;
        display: block;
        margin: auto 0;
        flex: 1;
        padding: 10px 30px;
        list-style: none;
        white-space: nowrap;
      }

      .nav-li:hover a {
        transition: 0.5s;
        color: var(--m-col-2);
      }

      .nav-li a, .cont a {
        text-decoration: none;
        color: white;
      }

      .burger-menu {
        display: none;
        width: 35px;
        height: 22px;
        margin: auto 10px;
      }

      .line {
        display: block;
        width: 100%;
        height: 5px;
        margin-bottom: 3px;
        background-color: black;
        border-bottom: 1px solid #333;
        border-radius: 5px;
      }

      .burgMain {
        cursor: pointer;
        display: block;
        width: 35px;
        height: 22px;
        margin: auto 10px;
      }

      .burgMain .line {
        background-color: white;
      }

      .headSlid {
        display: none;
        right: 0;
        z-index: 2;
        position: fixed;
        width: 400px;
        height: 100vh;
        background-color: black;
      }

      .cross {
        cursor: pointer;
        position: absolute;
        right: 0;
        margin: 15px 25px;
      }

      .cross svg {
        width: 30px;
        height: 30px;
        color: grey;
      }

      .headSlid .foot-logo {
        padding: 36px 25px 30px;
      }

      .cont-head {
        display: flex;
        padding: 30px 0;
      }

      .cont-head svg {
        display: block;
        margin-right: 10px;
        width: 30px;
        height: 30px;
        color: var(--m-col-2);
      }

      .cont-head p {
        flex: 1;
        color: white;
        margin-bottom: 0rem;
      }

      .cont-head a {
        text-decoration: none;
        color: white;
      }

      .cont-head.company-id p {
        font-size: 0.875em;
        line-height: 1.45;
        opacity: 0.8;
      }

      #hedMenuTwo {
        width: 100%;
        display: none;
        position: relative;
        top: 0;
        left: 0;
        background-color: #ffffff;
      }

      #hedMenuTwo nav {
        border: 2px solid #ffffff;
      }

      #hedMenuTwo nav a {
        text-decoration: none;
        color: black;
      }

      .nav-li1 {
        list-style: none;
        transition: 0.5s;
        border-bottom: 1px solid #333;
      }

      .nav-li1-1 {
        list-style: none;
      }

      #hedMenuTwo .nav-li1 > a,
      #hedMenuTwo .nav-li1-1 > a {
        display: block;
        padding: 15px;
      }

      .content-head {
        margin: auto;
        width: 100%;
        box-sizing: border-box;
        height: auto;
      }

      .single-item-block1 {
        height: auto;
        object-fit: cover;
        background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url(static/images/bg_2026-11-19_18-070.webp);
        background-position: center;
        background-size: cover;
      }


      .hero-box {
        display: flex;
        padding: 137px 0;
        flex-direction: row;
      }

      .img-head, .title-head {
        flex: 1;
      }

      .title-head {
        height: auto;
        margin: auto 0;
        color: white;
        padding: 0 30px;
      }

      .title-head h1 {
        padding: 30px 0;
        font-size: 36px;
      }

      .img-head {
          height: auto;
          margin: auto;
      }

      .img-head img {
        border-radius: 50px 10px;
        display: block;
        width: 60%;
        margin: 0 auto;
      }

      .main-cont {
        padding: 0;
        width: 100%;
        overflow-x: hidden;
      }

      .block-benefit {
        display: flex;
        padding-top: 89px;
        flex-direction: row;
      }

      .block1 {
        flex-direction: column;
        margin: 30px 50px;
        border-radius: 4px;
        padding: 30px 30px;
        display: flex;
        background-color: #00000005;
      }

      .icon1 {
        transition: 0.5s;
        border-radius: 50%;
        width: 80px;
        height: 80px;
        background-color: var(--m-col-2);
        margin: 30px auto 30px;
      }

      .icon1 svg {
        transition: 0.5s;
        position: relative;
        top: 50%;
        left: 50%;
        width: 50%;
        height: auto;
        transform: translate(-50%,-50%);
      }

      .block1-text {
        text-align: center;
      }

      .block1-text p {
        margin-bottom: 0rem;
      }
      .benef-box {
        width: 70%;
      }
      .benef-img {
        width: 30%;
      }

      .benef-img {
        height: auto;
        margin: auto;
      }

      .benef-img img {
        width: 100%;
        display: block;
        height: 400px;
        object-fit: contain;
      }

      .block1:hover .icon1 {
        background-color: black;
        transition: 0.5s;
      }

      .block1:hover .icon1 svg {
        color: white;
        transition: 0.5s;
      }

      .benef-box .btn-1, .benef-box .btn-2, .benef-box .btn-3, .benef-box.btn-4 {
        color: black;
      }

      .main-content {
        padding-top: 89px;
        display: flex;
        flex-direction: row;
      }

      .content, .img-content {
        flex: 1;
      }

      .content {
        order: 2;
        padding: 50px;
      }

      .img-content {
        order: 1;
        width: 100%;
        height: auto;
        margin: auto 0;
        display: flex;
        align-items: center;
        justify-content: center;
      }
     
      .img-content img {
        height: 271px;
        object-fit: contain;
        width: 100%;
        display: block;
        margin: 0 auto;
      }

      .price {
        display: inline-block;
        width: auto;
        padding: 10px 30px;
        margin-top: 10px;
        font-weight: 700;
        font-size: 20px;
        border-radius: 4px;
        background-color: var(--m-col-2);
      }

      .worker {
        display: flex;
        flex-direction: column;
        padding-top: 89px;
      }

      .box-worker {
        display: flex;
        flex-wrap: wrap;
      }

      .block2 {
        display: flex;
        flex-direction: column;
        flex: 1;
        margin: 30px;
      }

      .block2 img {
        width: 100%;
        border-radius: 50px 10px;
        filter: grayscale(100%);
        transition: 0.5s;
      }

      .block2 p {
        padding: 15px 0;
        margin-bottom: 0rem;
      }

      .block2 h3 {
        font-weight: 700;
        transition: 0.5s;
      }

      .block2:hover img {
        filter: grayscale(0%);
        transition: 0.5s;
      }

      .block2:hover h3 {
        color: var(--m-col-2);
        transition: 0.5s;
      }

      .slider1 {
        padding: 80px 0;
        background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(static/images/bg_2026-11-19_18-071.webp);
      }

      .content1 {
        margin: auto;
        padding: 30px;
        width: 100%;
        box-sizing: border-box;
      }

      .block3 {
        display: flex !important;
      }

      .block3 img {
        height: 55px;
        width: 100%;
        object-fit: contain;
        margin: auto;
      }

      .tariff {
        display: flex;
        flex-wrap: wrap;
        color: black;
        padding: 89px 0;
      }

      .tariff-block {
        transition: 0.5s;
        flex: 1;
        text-align: center;
        margin: 15px 30px;
        border: 1px solid grey;
        box-shadow: 5px 5px 18px #9b9696, -5px -5px 18px #a9a9a9;
        background-color: var(--m-col-2);
      }

      .wh-bg {
        background-color: white;
        padding: 30px 0;
        border-radius: 0 0 100px 100px;
      }

      .tariff-block .btn-1, .tariff-block .btn-2, .tariff-block .btn-3, .tariff-block .btn-4 {
        color: black;
        margin: 30px 30px;
        background-color: white;
      }

      .tariff-block .btn-5 {
        margin: 30px 30px;
      }

      .tariff-name {
        margin-bottom: 0rem;
        font-size: 25px;
      }

      .tariff-month {
        color: white;
        margin-bottom: 0rem;
        font-weight: 700;
        font-size: 33px;
        padding: 28px 10px 0;
      }

      .tarif1 {
        color: white;
        border-bottom: 2px solid white;
        margin-bottom: 0rem;
        padding: 28px 10px;
      }

      .tarif1 svg {
        width: 20px;
        padding-top: 3px;
        float: left;
        margin: auto 10px auto 0;
        height: 100%;
      }

      .tarif1 p {
        margin-bottom: 0rem;
      }

      .block-gallery {
        display: flex;
      }

      .title-gallery {
        padding-bottom: 30px;
        text-align: left;
      }

      .title-gallery h2 {
        font-weight: 600;
      }

      .block4 {
        margin-bottom: 30px;
        transition: 0.3s;
      }

      .block4 img {
        width: 100%;
        height: 100%;
        border-radius: 5px;
      }

      .block4:hover {
        transition: 0.3s;
        transform: scale(1.05);
      }

      .block4:hover img {
        box-shadow: 5px 5px 18px black, -5px -5px 18px black;
      }

      .comment {
        display: flex;
        padding: 50px 0;
        flex-direction: row;
      }

      .img-comment {
        flex: 1;
      }

      .img-comment img {
        object-fit: cover;
        width:100%;
        display: block;
        height: 450px;
      }

      .text-comment {
        display: flex;
        flex-direction: column;
      }

      .content2 {
        margin: auto;
        padding: 30px;
        width: 100%;
        max-width: 600px;
        box-sizing: border-box;
      }

      .main-comment {
        font-size: 20px;
      }

      .title-comment h2 {
        padding-bottom: 30px;
      }

      .block5 {
        display: flex;
        flex-direction: column;
        padding: 30px;
        border-radius: 5px;
        background-color: #00000005;
      }

      .img-and-name {
        display: flex;
      }

      .bl {
        width: 100px;
      }

      .bl img {
        width: 100%;
        border-radius: 50%;
      }

      .bl2 {
        height: auto;
        margin: auto 30px;
      }

      .bl2 h4 {
        font-weight: 700;
        color: var(--m-col-2);
      }

      .box {
        margin-top: 89px;
        background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(static/images/bg_2026-11-19_18-072.webp);
      }

      .main-form {
        display: flex;
        padding: 50px 0;
        flex-direction: row;
      }

      .video-and-stats, .forma {
        flex: 1;
      }

      .video-and-stats {
        display: flex;
        flex-direction: column;
        padding: 36px 60px;
      }

      .video-player {
        width: 100%;
        border-radius: 5px;
      }

      .main-stats {
        display: flex;
        padding-top: 100px;
        color: white;
      }

      .main-stats p {
        text-align: center;
      }

      .num {
        font-weight: 700;
        font-size: 25px;
      }

      .forma {
        padding: 30px 50px;
         background-color: #afabab;;
        border-radius: 5px;
      }

      .form-title {
        padding: 36px 0;
      }

      .form-title h2 {
        color: black;
        font-weight: 600;
        padding: 0;
      }

      .input-user--groupcomponent {
              border-radius: 22px;
              border: 0.5px solid #bbb;
              margin-bottom: 15px !important;
              padding: 10px 30px;
            }

            input::placeholder {
              color: black;
            }

            .textarea-user--groupcomponent {
              min-height: 150px;
              border-radius: 22px;
              border: 0.5px solid #bbb;
              padding: 10px 30px;
            }

            textarea::placeholder {
              color: black;
            }

            label {
              color: black;
            }

            .form-check {
              display: flex;
              padding: 22px;
            }

            .form-check label {
              display: block;
              text-align: center;
              padding: 0 10px;
            }

            .form-check a {
              color: black;
            }

            #check-inp {
              width: auto;
              margin: 0;
            }

            .block-form input, textarea {
              margin: 0 auto;
              width: 100%;
            }

      .block-form button {
        color: black;
      }

      .main-foot {
        padding: 50px 0;
        display: flex;
        flex-direction: column;
        background-color: black;
        width: 100%;
        overflow-x: hidden;
      }

      .map {
        padding: 0;
      }

      .cont-foot {
        display: flex;
        padding: 30px 50px;
        background-color: white;
        border-radius: 5px;
      }

      .cont-foot-title {
        height: auto;
        margin: auto 0;
      }

      .cont-foot-title h2 {
        font-weight: 700;
        padding: 0;
        color: var(--m-col-2);
      }

      .cont-foot-title p {
        text-align: center;
      }

      .block7 {
        flex: 1;
        height: auto;
        margin: auto 50px;
      }

      .block7 svg {
        width: 50px;
        height: 50px;
        margin-bottom: 15px;
        color: var(--m-col-2);
      }

      .block7 a {
        text-decoration: none;
        color: black;
      }

      .logo-and-news {
        display: flex;
        flex-direction: row;
        padding-top: 100px;
        padding-bottom: 50px;
      }

      .foot-logo {
        flex: 1;
        color: white;
      }

      .foot-logo p {
        padding-top: 30px;
        margin-bottom: 0rem;
      }

      .foot-menu {
        flex: 1;
      }

      .foot-menu h2 {
        text-align: center;
        color: white;
        padding: 0;
        font-weight: 600;
      }

      .foot-menu nav {
        flex-direction: column;
      }

      .foot-cont h2 {
        color: white;
        padding-bottom: 10px;
        font-weight: 600;
      }

      .newsletter {
        flex: 1;
        height: 100%;
        padding-bottom: 30px;
        color: white;
      }

      .newsletter h4 {
        padding: 0 0 30px;
      }

      .newsletter .input-user--groupcomponent {
        width: 100%;
      }

      .newsletter button {
        margin-top: 30px;
      }

      .footPrivBlok {
        border-top: 1px solid;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        padding: 30px 0 15px;
      }

      .footPrivBlok a {
        text-decoration: none;
        color: white;
      }

      .empty {
        height: 2px;
        width: 50px;
        margin-bottom: 15px;
        background-color: var(--m-col-2);
      }
      .single-item2 {
        direction: initial;
      }

      @media (max-width: 1200px) {

        .text-comment {
          width: 500px;
        }

      }

      @media (max-width: 991px) {
        .benef-img {
          width: 100%;
        }
        .benef-box {
          width: 100%;
        }
        .head-box {
          background-color: var(--m-col-2);
        }

        .logo-and-menu {
          position: relative;
        }

        .main-menu {
          display: none;
        }

        .burger-menu {
          display: block;
        }

        .burgMain {
          display: none;
        }

        .block-benefit {
          flex-direction: column;
        }

        .benef-img {
          margin: 30px auto;
        }

        .benef-img img {
          width: 100%;
        }

        .main-content {
          flex-direction: column;
        }

        .block2 {
          flex: none;
          margin: 20px 0;
          padding: 10px;
        }

        .tariff {
          flex-direction: column;
        }

        .comment {
          flex-direction: column;
        }

        .text-comment {
          width: 100%;
          margin-top: 50px;
        }

        .main-form {
          flex-direction: column;
        }

        .block7 {
          margin: auto 15px;
        }

        .logo-and-news {
          flex-direction: column;
        }

        .foot-logo {
          width: auto;
          margin: 0 auto;
          margin-bottom: 36px;
          text-align: center;
        }

        .newsletter {
          margin-top: 36px;
          text-align: center;
        }

      }

      @media(max-width: 767px) {

        .hero-box {
          flex-direction: column;
        }

        .img-head {
          order: 1;
          margin: 0 auto 50px;
        }

        .title-head {
          order: 2;
          text-align: center;
        }

        .title-head h1 {
          font-size: 20px;
        }

        .cont-foot {
          flex-direction: column;
        }

        .cont-foot-title {
          width: 100%;
          margin: 0 auto;
        }

        .block7 {
          width: auto;
          margin: 20px auto;
          text-align: center;
        }

        .footPrivBlok {
          flex-direction: column;
        }

        .footPrivBlok a {
          text-align: center;
        }

      }

      @media(max-width: 575px) {
        .img-content img {
          height: auto;
        }

        .title-head h1 {
          font-size: 20px;
        }

        .block1 {
          margin: 20px 5px;
        }

        .img-content {
          width: 100%;
          padding: 0 0 30px;
        }

        .content {
          padding: 10px;
        }

        .content2 {
          padding: 10px;
        }

        .video-and-stats {
          padding: 36px 10px;
        }

        .forma {
          padding: 30px 10px;
        }

        .cont-foot {
          padding: 30px 20px;
        }

        .foot-logo .name {
          font-size: 20px;
        }
      }
    
.company-id{display:inline-block;margin-top:.7em;font-size:.82em;opacity:.72;letter-spacing:.04em;line-height:1.5;text-decoration:none;cursor:default;pointer-events:none;flex-shrink:0;max-width:100%;}.company-id-wrap{flex-shrink:0;max-width:100%;}
</style>

    
  </head>
  <body>

    <style>.privacy-consent-popup {
	position: fixed;
	bottom: 20px;
	left: 20px;
	max-width: 350px;
	background-color: #2c2c2c;
	color: #ffffff;
	padding: 16px;
	border-radius: 8px;
	box-shadow: 0 4px 12px rgba(0,0,0,0.3);
	z-index: 10001;
	display: none;
	font-family: Arial, sans-serif;
	font-size: 14px;
	line-height: 1.4;
}
.privacy-consent-popup p {
	margin: 0 0 12px 0;
	padding: 0;
}
.privacy-consent-popup a {
	color: #4a9eff;
	text-decoration: underline;
}
.privacy-consent-popup a:hover {
	color: #66b3ff;
}
.privacy-consent-popup .cookie-buttons {
	display: flex;
	gap: 8px;
	margin-top: 12px;
}
.privacy-consent-popup button {
	padding: 8px 16px;
	border: none;
	border-radius: 4px;
	cursor: pointer;
	font-size: 13px;
	font-weight: 500;
	transition: background-color 0.2s;
}
.privacy-consent-popup .accept-btn {
	background-color: #4a9eff;
	color: #ffffff;
	flex: 1;
}
.privacy-consent-popup .accept-btn:hover {
	background-color: #3a8eef;
}
.privacy-consent-popup .decline-btn {
	background-color: #666666;
	color: #ffffff;
	flex: 1;
}
.privacy-consent-popup .decline-btn:hover {
	background-color: #777777;
}
@media (max-width: 480px) {
	.privacy-consent-popup {
		left: 10px;
		right: 10px;
		max-width: none;
		bottom: 10px;
	}
	.privacy-consent-popup .cookie-buttons {
		flex-direction: column;
	}
}</style>
<div class="privacy-consent-popup" id="cookieConsentModal">
	<p>We use cookies to improve your experience and analyze site traffic. View our <a href="cookiePolicy.html">Cookie Policy</a> for details. By continuing, you consent to our use of cookies.</p>
	<div class="cookie-buttons">
		<button class="accept-btn" onclick="acceptCookies()">Accept</button>
		<button class="decline-btn" onclick="declineCookies()">Decline</button>
	</div>
</div>
<script>function showCookieConsent() {
	if (!localStorage.getItem('cookieConsent')) {
		document.getElementById('cookieConsentModal').style.display = 'block';
	}
}
function acceptCookies() {
	localStorage.setItem('cookieConsent', 'accepted');
	document.getElementById('cookieConsentModal').style.display = 'none';
}
function declineCookies() {
	localStorage.setItem('cookieConsent', 'declined');
	document.getElementById('cookieConsentModal').style.display = 'none';
}
if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', showCookieConsent);
} else {
	showCookieConsent();
}</script>
    <header class="container-fluid main-header">
      <div class="container-fluid head-box">
        <div class="headSlid">
          <div class="cross">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square" viewBox="0 0 16 16">
              <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/>
              <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
            </svg>
          </div>
          <div class="foot-logo">
            <div class="logo-and-name">
              <div class="logo">
                <img src="logo.png" alt="" />
              </div>
              <div class="name">Dorsingio</div>
            </div>
            <p>At Dorsingio, we believe the perfect cup starts long before the water hits the grounds. We partner directly with small-scale farmers who prioritize soil health and traditional harvesting methods. By cutting out the middlemen, we ensure that every bean and leaf is traced back to its origin, honoring the hands that nurtured it. Our mission is simple: to bring you exceptional, single-origin flavors while fostering a transparent, sustainable supply chain that supports growers and respects the environment.</p>
          </div>

           <div class="cont-head">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16">
              <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
              <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
            </svg>
            <p>3345, 200th Street West, Farmington, 55024, United States</p>
          </div>
          <div class="cont-head">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
              <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
            </svg>
            <a href="mailto:info@dorsingio.org" class="a-email">info@dorsingio.org</a>
          </div>
          <div class="cont-head">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16">
              <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
            </svg>
            <a href="tel:6167419494" class="a-phone">6167419494</a>
          </div>

           
        </div>
        <div class="container">
          <div class="container logo-and-menu">
            <div class="logo-and-name">
              <div class="logo">
                <img src="logo.png" alt="" />
              </div>
              <div class="name">Dorsingio</div>
            </div>
            <div class="main-menu">
              <nav class="main-menu-list">
                <ul style="display: contents;">
                <li class="nav-li">
                  <a href="./#home" class="menu-a">Home</a>
                </li>
                <li class="nav-li">
                  <a href="./#benefit" class="menu-a">Our Advantages</a>
                </li>
                
                <li class="nav-li">
                  <a href="./#worker" class="menu-a">Our People</a>
                </li>
                 
                <li class="nav-li">
                  <a href="./#comment" class="menu-a">Comments</a>
                </li>
                
                              </ul>
              </nav>
            </div>
            <div class="burger-menu">
              <div class="func" onmousedown="openBurg()">
                <span class="line"></span>
                <span class="line"></span>
                <span class="line"></span>
              </div>
            </div>
            <div class="burgMain">
              <span class="line"></span>
              <span class="line"></span>
              <span class="line"></span>
            </div>
          </div>
        </div>
      </div>
      <div id="hedMenuTwo">
        <nav class="container">
                <ul style="display: contents;">
          <li class="nav-li1"><a href="./#home" class="menu-a">Home</a></li>
          <li class="nav-li1"><a href="./#benefit" class="menu-a">Our Advantages</a></li>
          
          <li class="nav-li1"><a href="./#worker" class="menu-a">Our People</a></li>
           
          <li class="nav-li1-1"><a href="./#comment" class="menu-a">Comments</a></li>
          
                        </ul>
              </nav>
      </div>
      <div class="content-head">
        <div class="slider single-item" style="direction: initial;">
          <div class="single-item-block1">
            <div class="container hero-box">
              <div class="img-head">
                <img src="static/images/img_vI0.webp" alt="" />
              </div>
              <div class="title-head">
                <h1>Premium Coffee and Tea Sourced with Purpose</h1>
                
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>
    


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-shopkl__dropdown{
		margin: 0px;
		padding: 0px;
		font-family: 'Cardo', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 285px 0px;
	}
	.bodyClass1-shopkl__dropdown{
		background: #fefdf8;
		color: #000000;
	}
	.bodyClass2-shopkl__dropdown{
		background: #9ddfd3;
		color: #fff;
	}
	.bodyClass3-shopkl__dropdown{
		background: #fff;
		color: #111;
	}
	.wrapage-block-shopkl__dropdown{
		background-size: 100%;
		width: 100%;
	}
	.box_main-shopkl__dropdown{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-shopkl__dropdown h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-shopkl__dropdown p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-shopkl__dropdown{
		text-align: center;
	}
	.mainBlock-shopkl__dropdown ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-shopkl__dropdown ul>li span{
		font-weight: bold;
	}
	.mainBlock-shopkl__dropdown{
		max-width: 761px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 10px;
	}
	.mainBlock-shopkl__dropdown .cBlock-shopkl__dropdown{
		text-align: center;
	}

	.bodyClass3-shopkl__dropdown .mainBlock-shopkl__dropdown{
		background: none;
		border-top: 2px solid #9ddfd3;
		border-bottom: 2px solid #9ddfd3;
	}
	.bodyClass2-shopkl__dropdown .mainBlock-shopkl__dropdown{
		background: #0C2233;
		color: #fff !important;
		box-shadow: 0px 0px 10px #0C2233;
	}
	.bodyClass2-shopkl__dropdown .mainBlock-shopkl__dropdown p{
		color: #fff !important;
	}
	.bodyClass1-shopkl__dropdown .mainBlock-shopkl__dropdown{
		background: #FFF7ED;
		color: #000000;
		border-left: 0px solid #151515;
	}
	.bodyClass1-shopkl__dropdown .mainBlock-shopkl__dropdown p{
		color: #000000 !important;
	}
	.order-shopkl__dropdown{
		font-size: 20px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-shopkl__dropdown p{
			padding: 0px 15px;
		  }
		  .box_main-shopkl__dropdown h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-shopkl__dropdown{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-shopkl__dropdown{
			height: 100%;
		}
	}
</style>
<div class="bodyClass2-shopkl__dropdown" id="mainWrapp-shopkl__dropdown">


	<div class="wrapage-block-shopkl__dropdown">
		<div class="box_main-shopkl__dropdown">
			<div class="mainBlock-shopkl__dropdown">
				<p>Greetings and welcome to our vibrant community!</p>
<p>What Comes Next?</p>
<p>You're on the verge of receiving a verification email. Please take a moment to inspect your inbox (and peek into the 'Spam' or 'Junk' folders should it seem missing).</p>
<p>Our forthcoming newsletters will be brimming with the freshest updates, special deals, upcoming events, and member-only exclusives.</p>
<p>Should queries or insights arise, we're only a message away. Your input is highly valued and always welcomed.</p>
<p>A Helpful Hint:</p>
<p>Consider adding our email to your contacts; this ensures our future communications grace your inbox directly, bypassing the 'Spam' or 'Promotions' folders.<br>
We're thrilled to count you among us! Brace for a trove of engaging and beneficial content ahead.</p>
<p class="cBlock-shopkl__dropdown">With our warmest regards!</p>
			</div>
		</div>
	</div>


</div>



    <footer class="container-fluid main-foot">
      <div class="container foot">
         <div class="cont-foot row row-cols-lg-2 row-cols-md-2 row-cols-sm-2 row-cols-4">
          <div class="col cont-foot-title">
            <h2>Contacts</h2>
            <p>Your feedback is invaluable to us! We are committed to improving your experience and appreciate you taking the time to share your thoughts. Please leave your comments, suggestions, or concerns in the box below and help us better meet your needs.</p>
          </div>
          <div class="col block7">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
              <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
            </svg>
            <h3>Mailing address</h3>
            <a href="mailto:info@dorsingio.org" class="a-email">info@dorsingio.org</a>
            
          </div>
          <div class="col block7">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16">
              <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
            </svg>
            <h3>Call me</h3>
            <a href="tel:6167419494" class="a-phone">6167419494</a>
          </div>
          <div class="col block7">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16">
              <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
              <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
            </svg>
            <h3>Address Location</h3>
            <p>3345, 200th Street West, Farmington, 55024, United States</p>
          </div>
        </div>
        
        <div class="logo-and-news">
          <div class="foot-logo">
            <div class="logo-and-name">
              <div class="logo">
                <img src="logo.png" alt="" />
              </div>
              <div class="name">Dorsingio</div>
            </div>
            <p>At Dorsingio, we believe the perfect cup starts long before the water hits the grounds. We partner directly with small-scale farmers who prioritize soil health and traditional harvesting methods. By cutting out the middlemen, we ensure that every bean and leaf is traced back to its origin, honoring the hands that nurtured it. Our mission is simple: to bring you exceptional, single-origin flavors while fostering a transparent, sustainable supply chain that supports growers and respects the environment.</p>
          </div>
          <div class="foot-menu">
            <h2>Menu</h2>
            <nav class="main-menu-list">
                <ul style="display: contents;">
              <li class="nav-li">
                <a href="./#home" class="menu-a">Home</a>
              </li>
              <li class="nav-li">
                <a href="./#benefit" class="menu-a">Our Advantages</a>
              </li>
              
              <li class="nav-li">
                <a href="./#worker" class="menu-a">Our People</a>
              </li>
               
              <li class="nav-li">
                <a href="./#comment" class="menu-a">Comments</a>
              </li>
              
                            </ul>
              </nav>
          </div>
          <div class="newsletter">
            <h4>Newsletter 10% discount</h4>
             <form method="post" action="{thx-page-newsletter}">
              <input type="email" name="email" class="input-user--groupcomponent" placeholder="Mailing address" required/>
              <button  type="submit" class="btn-2">
                I want to subscribe
              </button>
            </form>
          </div>
        </div>
        <div class="container footPrivBlok">
          <a href="policy.html">Privacy policy</a>
          <a href="terms.html">Terms & Conditions</a>
          <a href="disclaimer.html">Disclaimer</a>
                
        </div>
      </div>
    </footer>
    <script>
      let clickCount = 0;

      function openBurg() {
        clickCount++;

        if (clickCount % 2 === 0) {
          document.getElementById('hedMenuTwo').style.display = 'none';
        } else {
          document.getElementById('hedMenuTwo').style.display = 'block';
        }
      }

      window.addEventListener('resize', function () {
        document.getElementById('hedMenuTwo').style.display = 'none';

        clickCount = 0;
      });
    </script>

    <script>
        document.querySelector('.burgMain').addEventListener('click', function () {
          document.querySelector('.headSlid').style.display = 'block';
          document.querySelector('.headSlid').style.transition = 'opacity 0.8s';
          document.querySelector('.headSlid').style.opacity = '1';
      });

      document.querySelector('.cross').addEventListener('click', function () {
          let sidebar = document.querySelector('.headSlid');
          sidebar.style.transition = 'opacity 0.8s';
          sidebar.style.opacity = '0';
          setTimeout(() => {
              sidebar.style.display = 'none';
          }, 800);
      });
    </script>

    

</body>
</html>
