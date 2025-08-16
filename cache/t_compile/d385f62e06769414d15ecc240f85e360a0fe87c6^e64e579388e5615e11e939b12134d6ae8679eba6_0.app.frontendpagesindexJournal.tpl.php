<?php
/* Smarty version 4.5.5, created on 2025-08-16 03:41:42
  from 'app:frontendpagesindexJournal.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_689f9b8699ad45_75048254',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e64e579388e5615e11e939b12134d6ae8679eba6' => 
    array (
      0 => 'app:frontendpagesindexJournal.tpl',
      1 => 1755290494,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:frontend/components/header.tpl' => 1,
    'app:frontend/components/footer.tpl' => 1,
  ),
),false)) {
function content_689f9b8699ad45_75048254 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("app:frontend/components/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('pageTitleTranslated'=>$_smarty_tpl->tpl_vars['currentJournal']->value->getLocalizedName()), 0, false);
?>

<main id="" >
<div style="background-color:#F9FAFC;"> 
  <section style="background: linear-gradient(to right, #1A5276, #3099DC); color: white; padding: 60px 20px; text-align: center;">
  <h1 style="font-size: 32px; font-weight: bold;">Welcome to JUTI</h1>
  <p style="font-size: 18px; font-weigth:normal; max-width: 600px; margin: 10px auto;">
    Jurnal Ilmiah Teknologi Informasi - Publishing cutting-edge research in information technology and related fields
  </p>
  <button style="background-color: #FF3366; color: white; font-weight: bold; border: none; padding: 12px 24px; border-radius: 4px; font-size: 18px; margin-top: 20px; cursor: pointer; border-radius:90px;">
    SUBMIT MANUSCRIPT
  </button>
</section>


  <!-- Container utama (flex untuk main content + sidebar) -->
<section style="display: flex; gap: 30px; padding: 40px 20px; flex-wrap: wrap; ">

  <!-- KONTEN KIRI -->
  <div style="flex: 3; min-width: 600px;">
	<h3 style="margin: 20px 20px 5px 0; font-weight:bold; font-size:24px;">Latest Releases</h3>
	<p style="margin: 0 20px 20px 0; font-size: 13px; color: #4A5568;">Volume 11, Number 2, May 2025</p>
    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
      <!-- Left -->
      <div style="flex: 1; min-width: 300px; border: 1px solid #E8EDF4; border-radius: 12px; overflow: hidden; background-color: #fff; display: flex; flex-direction: column;">

  <!-- Kategori -->
  <div style="flex: 1; min-width: 300px; border: 1px solid #E8EDF4; border-radius: 12px; overflow: hidden; background-color: #fff; display: flex; flex-direction: column; height: 100%;">
  
  <!-- Atas (kategori atau gambar atau kosong) -->
  <div style="padding: 16px 20px;">
    <span style="
      display: inline-block;
      background-color: #1A5276;
      color: white;
      font-weight: 600;
      font-size: 15px;
      padding: 10px 28px;
      border-radius: 100px;
    ">
      AI/ML
    </span>
  </div>

  <!-- Bawah (konten dan author) -->
  <div style="padding: 20px; background-color: #F9FAFC; margin-top: auto;">
    <h3 style="margin: 0 0 8px 0; font-size: 18px; color: #0F172A; font-weight: 700;">
      A Deep Learning Application for Sentiment Analysis in Research
    </h3>
    <p style="font-size: 14px; color: #475569; margin: 0 0 20px 0; line-height: 1.6;">
      Deep Learning Applications for Sentiment Analysis in Research is an innovative approach that utilizes deep learning algorithms to evaluate and understand emotions in text.
    </p>

    <!-- Author + Button -->
    <div style="display: flex; justify-content: space-between; align-items: center;">
      <!-- Author -->
      <div style="display: flex; align-items: center; gap: 8px;">
        <div style="width: 32px; height: 32px; background-color: #DBEAFE; color: #1E3A8A; font-weight: bold; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
          CR
        </div>
        <div style="display: flex; flex-direction: column;">
          <span style="font-size: 13px; color: #0F172A; font-weight: 600;">Cindy Revalia</span>
          <span style="font-size: 12px; color: #64748B;">8 Minutes ago</span>
        </div>
      </div>

      <a href="#" style=" align-items: center; gap: 6px; background-color: #1A5276; color: white; padding: 8px 16px; border-radius: 100px; font-weight: 600; font-size: 14px; transition: none;">
        Read →
      </a>
    </div>
  </div>

</div>

</div>


      <!-- Right -->
	<div style="flex: 1; min-width: 300px; border: 1px solid #E8EDF4; padding:10px; border-radius:12px; background-color: #FFFFFF; gap: 12px; ">
		<h3 style="margin: 20px 0 20px 0; font-weight:bold; font-size:24px;">Latest Article</h3>
		<div style="display: flex; flex-direction: column;">
    
    
		<div style="display: flex; justify-content: space-between; align-items: center; background: #F0F4FF; border: 1px solid #E8EDF4; padding: 12px 16px; border-radius: 8px; margin-bottom:15px; ">
			<div>
				<p style="margin: 0; font-weight: bold; font-size: 15px; color: #1A1A1A;">Blockchain Implementation for IoT Security Systems</p>
				<p style="margin: 4px 0 0; font-size: 13px; color: #4A5568;">Jasmine Aziza, Adinda Shafa</p>
			</div>
      		<div style="width: 36px; height: 36px; background-color: #1A5276; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">
        	→
      		</div>
    	</div>

		<div style="display: flex; justify-content: space-between; align-items: center; background: #F0F4FF; border: 1px solid #E8EDF4; padding: 12px 16px; border-radius: 8px; margin-bottom:15px;">
			<div>
				<p style="margin: 0; font-weight: bold; font-size: 15px; color: #1A1A1A;">Blockchain Implementation for IoT Security Systems</p>
				<p style="margin: 4px 0 0; font-size: 13px; color: #4A5568;">Jasmine Aziza, Adinda Shafa</p>
			</div>
			<div style="width: 36px; height: 36px; background-color: #1A5276; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">
				→
			</div>
		</div>

		<div style="display: flex; justify-content: space-between; align-items: center; background: #F0F4FF; border: 1px solid #E8EDF4; padding: 12px 16px; border-radius: 8px; margin-bottom:15px;">
			<div>
				<p style="margin: 0; font-weight: bold; font-size: 15px; color: #1A1A1A;">Blockchain Implementation for IoT Security Systems</p>
				<p style="margin: 4px 0 0; font-size: 13px; color: #4A5568;">Jasmine Aziza, Adinda Shafa</p>
			</div>
			<div style="width: 36px; height: 36px; background-color: #1A5276; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">
				→
			</div>
		</div>

		<div style="display: flex; justify-content: space-between; align-items: center; background: #F0F4FF; border: 1px solid #E8EDF4; padding: 12px 16px; border-radius: 8px; margin-bottom:15px;">
			<div>
				<p style="margin: 0; font-weight: bold; font-size: 15px; color: #1A1A1A;">Blockchain Implementation for IoT Security Systems</p>
				<p style="margin: 4px 0 0; font-size: 13px; color: #4A5568;">Jasmine Aziza, Adinda Shafa</p>
			</div>
			<div style="width: 36px; height: 36px; background-color: #1A5276; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">
				→
			</div>
		</div>

  	</div>
</div>

    </div>

    <!-- Research Categories -->
   <section style="margin-top: 40px; font-family: sans-serif;">
  <h2 style="font-size: 22px; margin: 20px 0 5px 0; color: #0F172A; font-weight: bold;">
    Research Categories
  </h2>
  <p style="font-size: 14px; color: #64748B;">
    Explore Research Topics According to Your Interests
  </p>

  <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
    
    <!-- Artificial Intelligence -->
    <div style="flex: 1; min-width: 180px; background-color: white; padding: 24px; border-radius: 12px; text-align: center; box-shadow: 0 0 0 1px #E5EAF2;">
      <div style="background-color: #DBEAFE; border-radius: 9999px; width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; margin: auto;">
        <svg width="36" height="37" viewBox="0 0 36 37" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M13.25 36.5C11.55 36.5 10.1083 35.8667 8.925 34.6C7.74167 33.3333 7.06667 31.9 6.9 30.3C4.93333 30.1333 3.29167 29.3083 1.975 27.825C0.658333 26.3417 0 24.5333 0 22.4C0 21.6667 0.0916667 20.9583 0.275 20.275C0.458333 19.5917 0.733333 18.9333 1.1 18.3C0.733333 17.7 0.458333 17.0667 0.275 16.4C0.0916667 15.7333 0 15.0167 0 14.25C0 12.25 0.691667 10.5333 2.075 9.1C3.45833 7.66667 5.1 6.83333 7 6.6C7.06667 4.9 7.70833 3.45833 8.925 2.275C10.1417 1.09167 11.6 0.5 13.3 0.5C14.2667 0.5 15.125 0.675 15.875 1.025C16.625 1.375 17.3333 1.88333 18 2.55C18.6667 1.88333 19.3667 1.375 20.1 1.025C20.8333 0.675 21.6833 0.5 22.65 0.5C24.3167 0.5 25.75 1.09167 26.95 2.275C28.15 3.45833 28.8 4.9 28.9 6.6C30.8333 6.76667 32.5 7.575 33.9 9.025C35.3 10.475 36 12.2167 36 14.25C36 15.0167 35.9 15.7417 35.7 16.425C35.5 17.1083 35.2167 17.75 34.85 18.35C35.2167 19.0167 35.5 19.7167 35.7 20.45C35.9 21.1833 36 21.9 36 22.6C36 24.7333 35.3417 26.5083 34.025 27.925C32.7083 29.3417 31.0667 30.1333 29.1 30.3C28.9333 31.9 28.25 33.3333 27.05 34.6C25.85 35.8667 24.4167 36.5 22.75 36.5C21.75 36.5 20.8833 36.3333 20.15 36C19.4167 35.6667 18.7 35.1667 18 34.5C17.3 35.1667 16.5833 35.6667 15.85 36C15.1167 36.3333 14.25 36.5 13.25 36.5ZM19.5 6.5V30.5C19.5 31.3333 19.825 32.0417 20.475 32.625C21.125 33.2083 21.9 33.5 22.8 33.5C23.6667 33.5 24.4167 33.1167 25.05 32.35C25.6833 31.5833 26.0333 30.8 26.1 30C25.3333 29.7333 24.6167 29.375 23.95 28.925C23.2833 28.475 22.7167 27.9167 22.25 27.25C21.9833 26.8833 21.8833 26.5083 21.95 26.125C22.0167 25.7417 22.2333 25.4167 22.6 25.15C22.9667 24.8833 23.3417 24.7833 23.725 24.85C24.1083 24.9167 24.4333 25.1333 24.7 25.5C25.1333 26.1 25.6667 26.5583 26.3 26.875C26.9333 27.1917 27.6333 27.35 28.4 27.35C29.6667 27.35 30.75 26.9167 31.65 26.05C32.55 25.1833 33 24.0333 33 22.6C33 22.3 32.9667 21.9917 32.9 21.675C32.8333 21.3583 32.7667 21.0333 32.7 20.7C32.1 21.1333 31.4417 21.4583 30.725 21.675C30.0083 21.8917 29.2667 22 28.5 22C28.0667 22 27.7083 21.8583 27.425 21.575C27.1417 21.2917 27 20.9333 27 20.5C27 20.0667 27.1417 19.7083 27.425 19.425C27.7083 19.1417 28.0667 19 28.5 19C29.7667 19 30.8333 18.5333 31.7 17.6C32.5667 16.6667 33 15.55 33 14.25C33 12.9833 32.5333 11.9 31.6 11C30.6667 10.1 29.6 9.61667 28.4 9.55C28.0667 10.35 27.5917 11.0583 26.975 11.675C26.3583 12.2917 25.65 12.75 24.85 13.05C24.45 13.2167 24.0667 13.2083 23.7 13.025C23.3333 12.8417 23.0833 12.55 22.95 12.15C22.8167 11.75 22.8333 11.3583 23 10.975C23.1667 10.5917 23.45 10.3333 23.85 10.2C24.45 10 24.9417 9.6 25.325 9C25.7083 8.4 25.9 7.71667 25.9 6.95C25.9 5.98333 25.5833 5.16667 24.95 4.5C24.3167 3.83333 23.5667 3.5 22.7 3.5C21.8333 3.5 21.0833 3.79167 20.45 4.375C19.8167 4.95833 19.5 5.66667 19.5 6.5ZM16.5 30.5V6.5C16.5 5.66667 16.1917 4.95833 15.575 4.375C14.9583 3.79167 14.2 3.5 13.3 3.5C12.4333 3.5 11.675 3.83333 11.025 4.5C10.375 5.16667 10.05 5.98333 10.05 6.95C10.05 7.71667 10.2333 8.39167 10.6 8.975C10.9667 9.55833 11.45 9.95 12.05 10.15C12.45 10.2833 12.7417 10.5417 12.925 10.925C13.1083 11.3083 13.1333 11.6833 13 12.05C12.8333 12.45 12.5583 12.75 12.175 12.95C11.7917 13.15 11.4 13.1667 11 13C10.2 12.7333 9.5 12.2917 8.9 11.675C8.3 11.0583 7.83333 10.35 7.5 9.55C6.33333 9.65 5.29167 10.1417 4.375 11.025C3.45833 11.9083 3 12.9833 3 14.25C3 15.55 3.43333 16.6667 4.3 17.6C5.16667 18.5333 6.23333 19 7.5 19C7.93333 19 8.29167 19.1417 8.575 19.425C8.85833 19.7083 9 20.0667 9 20.5C9 20.9333 8.85833 21.2917 8.575 21.575C8.29167 21.8583 7.93333 22 7.5 22C6.73333 22 5.99167 21.8833 5.275 21.65C4.55833 21.4167 3.9 21.1 3.3 20.7C3.2 20.9667 3.125 21.25 3.075 21.55C3.025 21.85 3 22.15 3 22.45C3 23.8833 3.44167 25.0583 4.325 25.975C5.20833 26.8917 6.28333 27.35 7.55 27.35C8.28333 27.35 8.975 27.1833 9.625 26.85C10.275 26.5167 10.8167 26.0667 11.25 25.5C11.5167 25.1667 11.85 24.9583 12.25 24.875C12.65 24.7917 13.0167 24.8833 13.35 25.15C13.6833 25.4167 13.8917 25.75 13.975 26.15C14.0583 26.55 13.9667 26.9167 13.7 27.25C13.2333 27.9167 12.675 28.475 12.025 28.925C11.375 29.375 10.6667 29.7333 9.9 30C9.96667 30.8 10.3167 31.5833 10.95 32.35C11.5833 33.1167 12.35 33.5 13.25 33.5C14.15 33.5 14.9167 33.2083 15.55 32.625C16.1833 32.0417 16.5 31.3333 16.5 30.5Z" fill="#0057FF"/>
		</svg>

      </div>
      <h3 style="margin: 12px 0 4px; font-size: 16px; color: #0F172A; font-weight: 700;">Artificial Intelligence</h3>
      <p style="font-size: 14px; color: #475569; margin-bottom: 4px;">AI & Machine Learning</p>
      <p style="font-size: 13px; color: #475569;">45 articles</p>
    </div>

    <!-- Software Engineering -->
    <div style="flex: 1; min-width: 180px; background-color: white; padding: 24px; border-radius: 12px; text-align: center; box-shadow: 0 0 0 1px #E5EAF2;">
      <div style="background-color: #DCFCE7; border-radius: 9999px; width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; margin: auto;">
        <svg width="40" height="25" viewBox="0 0 40 25" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M12 24.3998L0 12.3998L12.1 0.299805L14.25 2.4498L4.3 12.3998L14.15 22.2498L12 24.3998ZM27.9 24.4998L25.75 22.3498L35.7 12.3998L25.85 2.5498L28 0.399805L40 12.3998L27.9 24.4998Z" fill="#16A34A"/>
		</svg>

      </div>
      <h3 style="margin: 12px 0 4px; font-size: 16px; color: #0F172A; font-weight: 700;">Software Engineering</h3>
      <p style="font-size: 14px; color: #475569; margin-bottom: 4px;">Development & Architecture</p>
      <p style="font-size: 13px; color: #475569;">32 articles</p>
    </div>

    <!-- Network & Security -->
    <div style="flex: 1; min-width: 180px; background-color: white; padding: 24px; border-radius: 12px; text-align: center; box-shadow: 0 0 0 1px #E5EAF2;">
      <div style="background-color: #EDE9FE; border-radius: 9999px; width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; margin: auto;">
        <!-- Shield Icon -->
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
      </div>
      <h3 style="margin: 12px 0 4px; font-size: 16px; color: #0F172A; font-weight: 700;">Network & Security</h3>
      <p style="font-size: 14px; color: #475569; margin-bottom: 4px;">Cybersecurity & Networks</p>
      <p style="font-size: 13px; color: #475569;">28 articles</p>
    </div>

    <!-- Computer Science -->
    <div style="flex: 1; min-width: 180px; background-color: white; padding: 24px; border-radius: 12px; text-align: center; box-shadow: 0 0 0 1px #E5EAF2;">
      <div style="background-color: #FFEDD5; border-radius: 9999px; width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; margin: auto;">
        <!-- Monitor Icon -->
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="3" width="20" height="14" rx="2"/>
          <path d="M8 21h8M12 17v4"/>
        </svg>
      </div>
      <h3 style="margin: 12px 0 4px; font-size: 16px; color: #0F172A; font-weight: 700;">Computer Science</h3>
      <p style="font-size: 14px; color: #475569; margin-bottom: 4px;">Theory & Applications</p>
      <p style="font-size: 13px; color: #475569;">52 articles</p>
    </div>
  </div>
<section style="padding: 32px; background-color: #f9fafb;">
  <h2 style="font-size: 22px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">Research Categories</h2>
  <p style="font-size: 14px; color: #6b7280; margin-bottom: 24px;">Explore Research Topics According to Your Interests</p>

  <div style="border-bottom: 1px solid #e5e7eb; padding-bottom: 20px; margin-bottom: 28px;">
    <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0 0 10px;">Blockchain-Based Identity Management System for IoT Devices</h3>
    <p style="font-size: 14px; color: #4A5568; margin: 0 0 4px;">
      <strong>Ravi Vendra Rishika</strong> Institut Teknologi Sepuluh Nopember<br>
      <strong>Baskoro Adi Pratomo</strong> Institut Teknologi Sepuluh Nopember<br>
      <strong>Shintami Chusnul Hidayati</strong> Institut Teknologi Sepuluh Nopember
    </p>

    <!-- DOI & Stats -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px; flex-wrap: wrap; margin-bottom:">
      <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
        <span style="font-size: 13px; color: #4A5568;">
          DOI: <a href="https://doi.org/10.12962/24068535.v23i1.a1241" style="color: #4A5568; text-decoration: underline;">https://doi.org/10.12962/24068535.v23i1.a1241</a>
        </span>
        <span style="display: flex; align-items: center; font-size: 13px; color: #6b7280; gap: 6px;">
          <svg xmlns="http://www.w3.org/2000/svg" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4.5C7.305 4.5 3.134 7.258 1.5 12c1.634 4.742 5.805 7.5 10.5 7.5s8.866-2.758 10.5-7.5c-1.634-4.742-5.805-7.5-10.5-7.5zm0 12c-2.48 0-4.5-2.019-4.5-4.5S9.52 7.5 12 7.5s4.5 2.019 4.5 4.5-2.02 4.5-4.5 4.5zm0-7.5c-1.659 0-3 1.342-3 3s1.341 3 3 3 3-1.342 3-3-1.341-3-3-3z"/></svg>
          892 views
        </span>
        <span style="display: flex; align-items: center; font-size: 13px; color: #6b7280; gap: 6px;">
          <svg xmlns="http://www.w3.org/2000/svg" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M5 20h14v-2H5v2zm7-18L5.33 9h4.67v6h4V9h4.67L12 2z"/></svg>
          189 downloads
        </span>
      </div>

      <!-- Buttons -->
      <div style="display: flex; gap: 10px; margin-top: 10px;">
        <button href="#" style="display: flex; align-items: center; padding: 6px 14px; font-size: 13px; color: #1f2937; background: #ffffff; border: 1px solid #d1d5db; border-radius: 6px; text-decoration: none; gap: 6px; transition: none;">
          <svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M9 9.5C9.97222 9.5 10.7986 9.15972 11.4792 8.47917C12.1597 7.79861 12.5 6.97222 12.5 6C12.5 5.02778 12.1597 4.20139 11.4792 3.52083C10.7986 2.84028 9.97222 2.5 9 2.5C8.02778 2.5 7.20139 2.84028 6.52083 3.52083C5.84028 4.20139 5.5 5.02778 5.5 6C5.5 6.97222 5.84028 7.79861 6.52083 8.47917C7.20139 9.15972 8.02778 9.5 9 9.5ZM9 8C8.44444 8 7.97222 7.80556 7.58333 7.41667C7.19444 7.02778 7 6.55556 7 6C7 5.44444 7.19444 4.97222 7.58333 4.58333C7.97222 4.19444 8.44444 4 9 4C9.55556 4 10.0278 4.19444 10.4167 4.58333C10.8056 4.97222 11 5.44444 11 6C11 6.55556 10.8056 7.02778 10.4167 7.41667C10.0278 7.80556 9.55556 8 9 8ZM9 12C7.01944 12 5.21528 11.4549 3.5875 10.3646C1.95972 9.27431 0.763889 7.81944 0 6C0.763889 4.18056 1.95972 2.72569 3.5875 1.63542C5.21528 0.545139 7.01944 0 9 0C10.9806 0 12.7847 0.545139 14.4125 1.63542C16.0403 2.72569 17.2361 4.18056 18 6C17.2361 7.81944 16.0403 9.27431 14.4125 10.3646C12.7847 11.4549 10.9806 12 9 12ZM9 10.5C10.5556 10.5 11.9931 10.0972 13.3125 9.29167C14.6319 8.48611 15.6458 7.38889 16.3542 6C15.6458 4.61111 14.6319 3.51389 13.3125 2.70833C11.9931 1.90278 10.5556 1.5 9 1.5C7.44444 1.5 6.00694 1.90278 4.6875 2.70833C3.36806 3.51389 2.35417 4.61111 1.64583 6C2.35417 7.38889 3.36806 8.48611 4.6875 9.29167C6.00694 10.0972 7.44444 10.5 9 10.5Z" fill="#020617"/>
			</svg>
          View
        </button>
        <button href="#" style="display: flex; align-items: center; padding: 6px 14px; font-size: 13px; color: #1f2937; background: #ffffff; border: 1px solid #d1d5db; border-radius: 6px; text-decoration: none; gap: 6px; transition: none;">
          <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M6 10L2 6L3.0625 4.9375L5.25 7.125V0H6.75V7.125L8.9375 4.9375L10 6L6 10ZM1.49417 13C1.08139 13 0.729167 12.8531 0.4375 12.5594C0.145833 12.2656 0 11.9125 0 11.5V10H1.5V11.5H10.5V10H12V11.5C12 11.9125 11.8531 12.2656 11.5592 12.5594C11.2653 12.8531 10.9119 13 10.4992 13H1.49417Z" fill="#020617"/>
			</svg>

          PDF
        </button>
      </div>
    </div>
  <div style="border-bottom: 1px solid #e5e7eb; padding-bottom: 20px; margin-bottom: 28px; ">
    <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0 0 10px;">Blockchain-Based Identity Management System for IoT Devices</h3>
    <p style="font-size: 14px; color: #4A5568; margin: 0 0 4px;">
      <strong>Ravi Vendra Rishika</strong> Institut Teknologi Sepuluh Nopember<br>
      <strong>Baskoro Adi Pratomo</strong> Institut Teknologi Sepuluh Nopember<br>
      <strong>Shintami Chusnul Hidayati</strong> Institut Teknologi Sepuluh Nopember
    </p>

    <!-- DOI & Stats -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px; flex-wrap: wrap;">
      <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
        <span style="font-size: 13px; color: #4A5568;">
          DOI: <a href="https://doi.org/10.12962/24068535.v23i1.a1241" style="color: #4A5568; text-decoration: underline;">https://doi.org/10.12962/24068535.v23i1.a1241</a>
        </span>
        <span style="display: flex; align-items: center; font-size: 13px; color: #6b7280; gap: 6px;">
          <svg xmlns="http://www.w3.org/2000/svg" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4.5C7.305 4.5 3.134 7.258 1.5 12c1.634 4.742 5.805 7.5 10.5 7.5s8.866-2.758 10.5-7.5c-1.634-4.742-5.805-7.5-10.5-7.5zm0 12c-2.48 0-4.5-2.019-4.5-4.5S9.52 7.5 12 7.5s4.5 2.019 4.5 4.5-2.02 4.5-4.5 4.5zm0-7.5c-1.659 0-3 1.342-3 3s1.341 3 3 3 3-1.342 3-3-1.341-3-3-3z"/></svg>
          892 views
        </span>
        <span style="display: flex; align-items: center; font-size: 13px; color: #6b7280; gap: 6px;">
          <svg xmlns="http://www.w3.org/2000/svg" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M5 20h14v-2H5v2zm7-18L5.33 9h4.67v6h4V9h4.67L12 2z"/></svg>
          189 downloads
        </span>
      </div>

      <!-- Buttons -->
      <div style="display: flex; gap: 10px; margin-top: 10px;">
        <button href="#" style="display: flex; align-items: center; padding: 6px 14px; font-size: 13px; color: #1f2937; background: #ffffff; border: 1px solid #d1d5db; border-radius: 6px; text-decoration: none; gap: 6px; transition: none;">
          <svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M9 9.5C9.97222 9.5 10.7986 9.15972 11.4792 8.47917C12.1597 7.79861 12.5 6.97222 12.5 6C12.5 5.02778 12.1597 4.20139 11.4792 3.52083C10.7986 2.84028 9.97222 2.5 9 2.5C8.02778 2.5 7.20139 2.84028 6.52083 3.52083C5.84028 4.20139 5.5 5.02778 5.5 6C5.5 6.97222 5.84028 7.79861 6.52083 8.47917C7.20139 9.15972 8.02778 9.5 9 9.5ZM9 8C8.44444 8 7.97222 7.80556 7.58333 7.41667C7.19444 7.02778 7 6.55556 7 6C7 5.44444 7.19444 4.97222 7.58333 4.58333C7.97222 4.19444 8.44444 4 9 4C9.55556 4 10.0278 4.19444 10.4167 4.58333C10.8056 4.97222 11 5.44444 11 6C11 6.55556 10.8056 7.02778 10.4167 7.41667C10.0278 7.80556 9.55556 8 9 8ZM9 12C7.01944 12 5.21528 11.4549 3.5875 10.3646C1.95972 9.27431 0.763889 7.81944 0 6C0.763889 4.18056 1.95972 2.72569 3.5875 1.63542C5.21528 0.545139 7.01944 0 9 0C10.9806 0 12.7847 0.545139 14.4125 1.63542C16.0403 2.72569 17.2361 4.18056 18 6C17.2361 7.81944 16.0403 9.27431 14.4125 10.3646C12.7847 11.4549 10.9806 12 9 12ZM9 10.5C10.5556 10.5 11.9931 10.0972 13.3125 9.29167C14.6319 8.48611 15.6458 7.38889 16.3542 6C15.6458 4.61111 14.6319 3.51389 13.3125 2.70833C11.9931 1.90278 10.5556 1.5 9 1.5C7.44444 1.5 6.00694 1.90278 4.6875 2.70833C3.36806 3.51389 2.35417 4.61111 1.64583 6C2.35417 7.38889 3.36806 8.48611 4.6875 9.29167C6.00694 10.0972 7.44444 10.5 9 10.5Z" fill="#020617"/>
			</svg>
          View
        </button>
        <button href="#" style="display: flex; align-items: center; padding: 6px 14px; font-size: 13px; color: #1f2937; background: #ffffff; border: 1px solid #d1d5db; border-radius: 6px; text-decoration: none; gap: 6px; transition: none;">
          <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M6 10L2 6L3.0625 4.9375L5.25 7.125V0H6.75V7.125L8.9375 4.9375L10 6L6 10ZM1.49417 13C1.08139 13 0.729167 12.8531 0.4375 12.5594C0.145833 12.2656 0 11.9125 0 11.5V10H1.5V11.5H10.5V10H12V11.5C12 11.9125 11.8531 12.2656 11.5592 12.5594C11.2653 12.8531 10.9119 13 10.4992 13H1.49417Z" fill="#020617"/>
			</svg>

          PDF
        </button>
      </div>
    </div>
  <div style="border-bottom: 1px solid #e5e7eb; padding-bottom: 20px; margin-bottom: 28px;">
    <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0 0 10px;">Blockchain-Based Identity Management System for IoT Devices</h3>
    <p style="font-size: 14px; color: #4A5568; margin: 0 0 4px;">
      <strong>Ravi Vendra Rishika</strong> Institut Teknologi Sepuluh Nopember<br>
      <strong>Baskoro Adi Pratomo</strong> Institut Teknologi Sepuluh Nopember<br>
      <strong>Shintami Chusnul Hidayati</strong> Institut Teknologi Sepuluh Nopember
    </p>

    <!-- DOI & Stats -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px; flex-wrap: wrap;">
      <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
        <span style="font-size: 13px; color: #4A5568;">
          DOI: <a href="https://doi.org/10.12962/24068535.v23i1.a1241" style="color: #4A5568; text-decoration: underline;">https://doi.org/10.12962/24068535.v23i1.a1241</a>
        </span>
        <span style="display: flex; align-items: center; font-size: 13px; color: #6b7280; gap: 6px;">
          <svg xmlns="http://www.w3.org/2000/svg" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4.5C7.305 4.5 3.134 7.258 1.5 12c1.634 4.742 5.805 7.5 10.5 7.5s8.866-2.758 10.5-7.5c-1.634-4.742-5.805-7.5-10.5-7.5zm0 12c-2.48 0-4.5-2.019-4.5-4.5S9.52 7.5 12 7.5s4.5 2.019 4.5 4.5-2.02 4.5-4.5 4.5zm0-7.5c-1.659 0-3 1.342-3 3s1.341 3 3 3 3-1.342 3-3-1.341-3-3-3z"/></svg>
          892 views
        </span>
        <span style="display: flex; align-items: center; font-size: 13px; color: #6b7280; gap: 6px;">
          <svg xmlns="http://www.w3.org/2000/svg" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M5 20h14v-2H5v2zm7-18L5.33 9h4.67v6h4V9h4.67L12 2z"/></svg>
          189 downloads
        </span>
      </div>

      <!-- Buttons -->
      <div style="display: flex; gap: 10px; margin-top: 10px;">
        <button href="#" style="display: flex; align-items: center; padding: 6px 14px; font-size: 13px; color: #1f2937; background: #ffffff; border: 1px solid #d1d5db; border-radius: 6px; text-decoration: none; gap: 6px; transition: none;">
          <svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M9 9.5C9.97222 9.5 10.7986 9.15972 11.4792 8.47917C12.1597 7.79861 12.5 6.97222 12.5 6C12.5 5.02778 12.1597 4.20139 11.4792 3.52083C10.7986 2.84028 9.97222 2.5 9 2.5C8.02778 2.5 7.20139 2.84028 6.52083 3.52083C5.84028 4.20139 5.5 5.02778 5.5 6C5.5 6.97222 5.84028 7.79861 6.52083 8.47917C7.20139 9.15972 8.02778 9.5 9 9.5ZM9 8C8.44444 8 7.97222 7.80556 7.58333 7.41667C7.19444 7.02778 7 6.55556 7 6C7 5.44444 7.19444 4.97222 7.58333 4.58333C7.97222 4.19444 8.44444 4 9 4C9.55556 4 10.0278 4.19444 10.4167 4.58333C10.8056 4.97222 11 5.44444 11 6C11 6.55556 10.8056 7.02778 10.4167 7.41667C10.0278 7.80556 9.55556 8 9 8ZM9 12C7.01944 12 5.21528 11.4549 3.5875 10.3646C1.95972 9.27431 0.763889 7.81944 0 6C0.763889 4.18056 1.95972 2.72569 3.5875 1.63542C5.21528 0.545139 7.01944 0 9 0C10.9806 0 12.7847 0.545139 14.4125 1.63542C16.0403 2.72569 17.2361 4.18056 18 6C17.2361 7.81944 16.0403 9.27431 14.4125 10.3646C12.7847 11.4549 10.9806 12 9 12ZM9 10.5C10.5556 10.5 11.9931 10.0972 13.3125 9.29167C14.6319 8.48611 15.6458 7.38889 16.3542 6C15.6458 4.61111 14.6319 3.51389 13.3125 2.70833C11.9931 1.90278 10.5556 1.5 9 1.5C7.44444 1.5 6.00694 1.90278 4.6875 2.70833C3.36806 3.51389 2.35417 4.61111 1.64583 6C2.35417 7.38889 3.36806 8.48611 4.6875 9.29167C6.00694 10.0972 7.44444 10.5 9 10.5Z" fill="#020617"/>
			</svg>
          View
        </button>
        <button href="#" style="display: flex; align-items: center; padding: 6px 14px; font-size: 13px; color: #1f2937; background: #ffffff; border: 1px solid #d1d5db; border-radius: 6px; text-decoration: none; gap: 6px; transition: none;">
          <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M6 10L2 6L3.0625 4.9375L5.25 7.125V0H6.75V7.125L8.9375 4.9375L10 6L6 10ZM1.49417 13C1.08139 13 0.729167 12.8531 0.4375 12.5594C0.145833 12.2656 0 11.9125 0 11.5V10H1.5V11.5H10.5V10H12V11.5C12 11.9125 11.8531 12.2656 11.5592 12.5594C11.2653 12.8531 10.9119 13 10.4992 13H1.49417Z" fill="#020617"/>
			</svg>

          PDF
        </button>
      </div>
    </div>
  </div>

  <!-- Load More Button -->
 <div style="text-align: center; width: 100%; margin-top: 20px;">
  <button style="
    width: 100%;
    padding: 12px 20px;
    font-size: 13px;
    background: #ffffff;
    border: 1px solid #d1d5db;
    color: #374151;
    border-radius: 6px;
    cursor: pointer;
  ">
    Load More Articles
  </button>
</div>

</section>



  </div>

 <aside style="flex: 1; min-width: 260px; display: flex; flex-direction: column; gap: 24px; font-family: sans-serif;">

  <!-- E-ISSN -->
  <div style="padding: 20px; background: #FFFFFF; border-radius: 12px;">
    <h4 style="font-size: 20px; color: #1A5276; margin-bottom: 10px; font-weight: 600; margin: 0px 0 4px 0;">E-ISSN</h4>
    <p style="font-size: 13px; margin: 0;"><strong>e-ISSN:</strong> 2579-3675</p>
    <p style="font-size: 13px; margin: 0;"><strong>p-ISSN:</strong> 2579-3667</p>
  </div>

  <!-- Template -->
  <div style="padding: 20px; background: #FFFFFF; border-radius: 12px;">
    <h4 style="font-size: 14px; color: #1E3A8A; margin-bottom: 12px; font-weight: 600; margin: 0px 0 4px 0;">TEMPLATE</h4>
    <div style="display: flex; gap: 10px; margin-bottom: 16px;">
      <div style="display: flex; gap: 20px; align-items: center;">

  <a href="https://docs.google.com/document/d/1UCYFDtLFucUfQGF8gdSet-zik9xGrLxS/edit?usp=drivesdk&ouid=107253328380368277588&rtpof=true&sd=true" target="_blank" rel="noopener noreferrer" style="text-decoration: none;">
    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="60" height="60" viewBox="0 0 48 48">
<linearGradient id="Q7XamDf1hnh~bz~vAO7C6a_pGHcje298xSl_gr1" x1="28" x2="28" y1="14.966" y2="6.45" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#42a3f2"></stop><stop offset="1" stop-color="#42a4eb"></stop></linearGradient><path fill="url(#Q7XamDf1hnh~bz~vAO7C6a_pGHcje298xSl_gr1)" d="M42,6H14c-1.105,0-2,0.895-2,2v7.003h32V8C44,6.895,43.105,6,42,6z"></path><linearGradient id="Q7XamDf1hnh~bz~vAO7C6b_pGHcje298xSl_gr2" x1="28" x2="28" y1="42" y2="33.054" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#11408a"></stop><stop offset="1" stop-color="#103f8f"></stop></linearGradient><path fill="url(#Q7XamDf1hnh~bz~vAO7C6b_pGHcje298xSl_gr2)" d="M12,33.054V40c0,1.105,0.895,2,2,2h28c1.105,0,2-0.895,2-2v-6.946H12z"></path><linearGradient id="Q7XamDf1hnh~bz~vAO7C6c_pGHcje298xSl_gr3" x1="28" x2="28" y1="-15.46" y2="-15.521" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#3079d6"></stop><stop offset="1" stop-color="#297cd2"></stop></linearGradient><path fill="url(#Q7XamDf1hnh~bz~vAO7C6c_pGHcje298xSl_gr3)" d="M12,15.003h32v9.002H12V15.003z"></path><linearGradient id="Q7XamDf1hnh~bz~vAO7C6d_pGHcje298xSl_gr4" x1="12" x2="44" y1="28.53" y2="28.53" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#1d59b3"></stop><stop offset="1" stop-color="#195bbc"></stop></linearGradient><path fill="url(#Q7XamDf1hnh~bz~vAO7C6d_pGHcje298xSl_gr4)" d="M12,24.005h32v9.05H12V24.005z"></path><path d="M22.319,13H12v24h10.319C24.352,37,26,35.352,26,33.319V16.681C26,14.648,24.352,13,22.319,13z" opacity=".05"></path><path d="M22.213,36H12V13.333h10.213c1.724,0,3.121,1.397,3.121,3.121v16.425	C25.333,34.603,23.936,36,22.213,36z" opacity=".07"></path><path d="M22.106,35H12V13.667h10.106c1.414,0,2.56,1.146,2.56,2.56V32.44C24.667,33.854,23.52,35,22.106,35z" opacity=".09"></path><linearGradient id="Q7XamDf1hnh~bz~vAO7C6e_pGHcje298xSl_gr5" x1="4.744" x2="23.494" y1="14.744" y2="33.493" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#256ac2"></stop><stop offset="1" stop-color="#1247ad"></stop></linearGradient><path fill="url(#Q7XamDf1hnh~bz~vAO7C6e_pGHcje298xSl_gr5)" d="M22,34H6c-1.105,0-2-0.895-2-2V16c0-1.105,0.895-2,2-2h16c1.105,0,2,0.895,2,2v16	C24,33.105,23.105,34,22,34z"></path><path fill="#fff" d="M18.403,19l-1.546,7.264L15.144,19h-2.187l-1.767,7.489L9.597,19H7.641l2.344,10h2.352l1.713-7.689	L15.764,29h2.251l2.344-10H18.403z"></path>
</svg>
  </a>

  <!-- Typst Icon -->
  <a href="https://typst.app/universe/package/juti" target="_blank" rel="noopener noreferrer" style="text-decoration: none;">
    <img src="/public/site/typst.jpeg" alt="Typst" style="height: 50px;">
  </a>

</div>

    </div>
  </div>
		<div style="padding: 20px; background: #FFFFFF; border-radius: 12px;">
			<button style="background-color: #1A5276; color: white; font-weight: 600; border: none; padding: 10px; border-radius: 6px; width: 100%; font-size: 14px; cursor: pointer;">MAKE A SUBMISSION</button>
		</div>
  <!-- Reference Style -->
  <div style="padding: 20px; background: #FFFFFF; border-radius: 12px;">
    <h4 style="font-size: 14px; color: #1E3A8A; margin-bottom: 12px; font-weight: 600; margin: 0px 0 4px 0;">REFERENCE STYLE</h4>
    <div style="display: flex; gap: 10px; align-items: center;">
  <a href="https://www.ieee.org/" target="_blank" rel="noopener noreferrer" style="text-decoration: none;">
  <img src="/public/site/IEEE.png" alt="IEEE" style="height: 60px; display: block;">
</a>

<a href="https://www.mendeley.com/" target="_blank" rel="noopener noreferrer" style="text-decoration: none;">
  <img src="/public/site/Mendeley.png" alt="Mendeley" style="height: 60px; display: block;">
</a>

</a>

    </div>
  </div>

  <!-- Indexed By -->
  <div style="padding: 20px; background: #FFFFFF; border-radius: 12px;">
    <h4 style="font-size: 14px; color: #1E3A8A; margin-bottom: 12px; font-weight: 600; margin: 0px 0 4px 0;">INDEXED BY</h4>
    <div style="display: flex; flex-wrap: wrap; gap: 12px;">
  <a href="https://www.doaj.org/" target="_blank" rel="noopener noreferrer">
    <img src="/public/site/doaj.png" alt="DOAJ" style="height:30px;">
  </a>
  <a href="https://www.crossref.org/" target="_blank" rel="noopener noreferrer">
    <img src="/public/site/crossref.png" alt="Crossref" style="height: 30px;">
  </a>
  <a href="https://scholar.google.com/" target="_blank" rel="noopener noreferrer">
    <img src="/public/site/shcolar.png" alt="Google Scholar" style="height: 30px;">
  </a>
  <a href="https://sinta.kemdikbud.go.id/" target="_blank" rel="noopener noreferrer">
    <img src="/public/site/sinta.png" alt="Sinta" style="height: 30px;">
  </a>
  <a href="https://garuda.kemdikbud.go.id/" target="_blank" rel="noopener noreferrer">
    <img src="/public/site/garuda.png" alt="Garuda" style="height: 30px;">
  </a>
  <a href="https://www.dimensions.ai/" target="_blank" rel="noopener noreferrer">
    <img src="/public/site/dimension.png" alt="Dimensions" style="height: 30px;">
  </a>
  <a href="https://www.scilit.net/" target="_blank" rel="noopener noreferrer">
    <img src="/public/site/scilit.png" alt="Scilit" style="height: 30px;">
  </a>
</div>

  </div>

  <!-- Stat Counter -->
  <div style="padding: 20px; background: #FFFFFF; border-radius: 12px;">
    <h4 style="font-size: 14px; color: #1E3A8A; margin-bottom: 12px; font-weight: 600; margin: 0px 0 4px 0;">STAT COUNTER</h4>
    <div style="border: 1px solid #e2e8f0; padding: 10px; text-align: center; border-radius: 8px;">
      <p style="margin: 0; font-size: 18px; font-weight: 700; color: #1E3A8A;">125,847</p>
      <span style="font-size: 12px; color: #64748B;">Total Views</span>
    </div>
  </div>

  <!-- Visitor Counter -->
  <div style="padding: 20px; background: #FFFFFF; border-radius: 12px;">
    <h4 style="font-size: 14px; color: #1E3A8A; margin-bottom: 12px; font-weight: 600; margin: 0px 0 4px 0;">VISITOR COUNTER</h4>
    <ul style="list-style: none; padding-left: 0; font-size: 14px; margin: 0;">
      <li style="margin-bottom: 8px;"><span style="display:inline-block;width:20px;height:20px;background:#ef4444;border-radius:2px;margin-right:8px;"></span>Indonesia — 45,231</li>
      <li style="margin-bottom: 8px;"><span style="display:inline-block;width:20px;height:20px;background:#3b82f6;border-radius:2px;margin-right:8px;"></span>Malaysia — 12,456</li>
      <li style="margin-bottom: 8px;"><span style="display:inline-block;width:20px;height:20px;background:#22c55e;border-radius:2px;margin-right:8px;"></span>Thailand — 32,789</li>
      <li style="margin-bottom: 8px;"><span style="display:inline-block;width:20px;height:20px;background:#eab308;border-radius:2px;margin-right:8px;"></span>Philippines — 25,678</li>
      <li><span style="display:inline-block;width:20px;height:20px;background:#a855f7;border-radius:2px;margin-right:8px;"></span>Others — 18,902</li>
    </ul>
  </div>
</aside>

</section>
</div>

</main><!-- .page -->

<?php if ($_smarty_tpl->tpl_vars['additionalHomeContent']->value) {?>
    <aside style="background-color: <?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['lastSectionColor']->value ));?>
;">
        <div style="padding: 40px 20px;">
            <?php echo $_smarty_tpl->tpl_vars['additionalHomeContent']->value;?>

        </div>
    </aside>
<?php }?>

<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
