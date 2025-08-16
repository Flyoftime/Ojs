{**
 * templates/frontend/pages/editorialTeam.tpl
 *
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v2. For full terms see the file docs/COPYING.
 *
 * @brief Display the page to view the latest EditorialTeams
 *
 * @uses $editorialTeams array List of editorialTeams
 *}
{include file="frontend/components/header.tpl" pageTitle="Reviewers"}

<main class="page" style="padding: 40px 20px; background-color: #F8FAFC;">
  <div style="width: 100%;margin: auto;">

    <h2 style="text-align: center; color: #1A5276 ; font-size: px; font-weight: bold;">Reviewers</h2>
	<hr style="width: 100px; height: 3px; background-color: #F39C12; border: none; margin: 10px auto 30px auto;" />
    <p style="text-align: center; color: #6b7280; font-size: 14px;">
    Our dedicated team of expert reviewers
    </p>

    <!-- Grid Editorial Members -->
    <div style="display: flex; flex-wrap: wrap; gap: 70px; justify-content: start;">
    {assign var=members value=[
      ['name'=>'Ahmad Hoirul Basori', 'aff'=>'King Abdulaziz University, Saudi Arabia', 'email'=>'imamkamal@its.ac.id', 
    'publikasi'=>[
        ['label'=>'Google Scholar', 'url'=>'https://scholar.google.co.id/citations?hl=id&user=VmTjJA0AAAAJ'],
        ['label'=>'Scopus', 'url'=>'https://www.scopus.com/authid/detail.uri?authorId=24765987500']
      ]
    ],
    ['name'=>'Didik Purwanto', 'aff'=>'National Taiwan University of Science and Technology, Taipei, Province of China', 'email'=>'imamkamal@its.ac.id',
    'publikasi'=>[
        ['label'=>'Google Scholar', 'url'=>'https://scholar.google.co.id/citations?hl=id&user=nQsP3hYAAAAJ'],
        ['label'=>'Scopus', 'url'=>'https://www.scopus.com/authid/detail.uri?authorId=57195938972']
    ]
    ],
    ['name'=>'Khurshed Ali  ', 'aff'=>'National Taiwan University of Science and Technology, Taipei, Province of China', 'email'=>'imamkamal@its.ac.id',
    'publikasi'=>[
        ['label'=>'Google Scholar', 'url'=>'https://scholar.google.com/citations?hl=en&user=HVHOnMsAAAAJ'],
        ['label'=>'Scopus', 'url'=>'https://www.scopus.com/authid/detail.uri?authorId=57205200524']
    ]
    ],
     [
    'name' => 'Kuldip Paliwal',
    'aff' => 'Griffith University, Brisbane, Australia',
    'email' => 'imamkamal@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=en&user=htL6l_IAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=7005281122']
    ]
  ],
  [
    'name' => 'Muhammad Hanif Ramadhan',
    'aff' => 'Pusan National University, South Korea',
    'email' => 'imamkamal@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=EgJCtrkAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57520100400']
    ]
  ],
  [
    'name' => 'Maurice Nthabaori',
    'aff' => 'Monash University, Australia',
    'email' => 'imamkamal@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=wc-LuFAAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57202859133']
    ]
  ],
  [
    'name' => 'Subagyo',
    'aff' => 'Universitas Gajah Mada, Indonesia',
    'email' => 'imamkamal@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?user=7MLbfHoAAAAJ&hl=en'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=7409884598']
    ]
  ],
  [
    'name' => 'Nurul Fajrin Ariyani',
    'aff' => 'Oxford University, United Kingdom',
    'email' => 'imamkamal@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=5_y10vsAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57189234962']
    ]
  ],
  [
    'name' => 'Pascal Maniriho',
    'aff' => 'Rwanda Polytechnic-IPRC Kigali, Rwanda',
    'email' => 'imamkamal@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=EIZylHMAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57200558603']
    ]
  ],
  [
    'name' => 'Ryandhiams Zezario',
    'aff' => 'National Taiwan University, Province of China',
    'email' => 'suzfmanagers@upm.edu.my',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=czoBHtoAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57194450269']
    ]
  ],
  [
    'name' => 'Vuppala Sunkanya',
    'aff' => 'Osmania University, Hyderabad, India',
    'email' => 'sunkanyavuppala@osmania.ac.in',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=en&user=hszdPh0AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=58410419400']
    ]
  ],
  [
    'name' => 'Wahyu Wiratama',
    'aff' => 'COYOTE Co., Ltd., Korea',
    'email' => 'wahyu@uph.edu',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=TLfpmAoAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57204109195']
    ]
  ],
  [
    'name' => 'Alif Nur Iman',
    'aff' => 'Pusan National University, South Korea',
    'email' => 'nuriman@pusan.ac.kr',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=jK138RUAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57204109195']
    ]
  ],
  [
    'name' => 'Abdi Suryadinata Telaga',
    'aff' => 'Astra Manufacturing Polytechnic, Indonesia',
    'email' => 'abdi.suryadinata@polman.astra.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=lBynie4AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56104037400']
    ]
  ],
  [
    'name' => 'Andik Ampuh Yunanto',
    'aff' => 'Politeknik Elektronika Negeri Surabaya, Indonesia',
    'email' => 'andik@pens.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=NBAhMVgAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57211335585']
    ]
  ],
  [
    'name' => 'Andi Terniawaru',
    'aff' => 'Indonesia',
    'email' => 'anditerniawaru@gmail.com',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=cjw_M4sAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=55847268600']
    ]
  ],
  [
    'name' => 'Arna Fariza',
    'aff' => 'Politeknik Negeri Surabaya, Indonesia',
    'email' => 'arna@polsri.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=3rXqVMcAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57189232284']
    ]
  ],
  [
    'name' => 'Dedy Rahman Wijaya',
    'aff' => 'Telkom University, Indonesia',
    'email' => 'dedyrahman@telkomuniversity.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=xBxSZaAAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56094759900']
    ]
  ],
  [
    'name' => 'Dinial Utami Nurul Qomariah',
    'aff' => 'Universitas Wijaya Kusuma, Indonesia',
    'email' => 'neng.kosayu@uwks.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?user=Ftd4zMQAAAAJ&hl=id'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57203119638']
    ]
  ],
  [
    'name' => 'Evi Triandini',
    'aff' => 'STIKOM Bali, Indonesia',
    'email' => 'evi@stikom-bali.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=9N8JRC4AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57195620759']
    ]
  ],
    ['name'=>'Hendra Mesra', 'aff'=>'Hasanuddin University, Indonesia', 'email'=>'hendra.mesra@unhas.ac.id', 
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=LrW81jIAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56780285900']
    ]
    ],
    ['name'=>'Indah Siradjuddin', 'aff'=>'Trunojoyo University, Indonesia', 'email'=>'indah.siradjuddin@trunojoyo.ac.id', 
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=fVsRr8UAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=48161914300']
    ]],
    ['name'=>'Intan Dzikria', 'aff'=>'Universitas Trunojoyo Madura, Indonesia', 'email'=>'intan.dzikria@trunojoyo.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=TObzJO8AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57216610987']
    ]
    ],
    ['name'=>'Ivan Kristianto Singgih', 'aff'=>'Surabaya University, Indonesia', 'email'=>'ivan@ubaya.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=Ux0YSfYAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57095064900']
    ]],
    ['name'=>'Leon Abdillah', 'aff'=>'Universitas Bina Darma, Indonesia', 'email'=>'leon@binadarma.ac.id', 
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=BXFFHDMAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57200984011']
    ]],
    ['name'=>'Lia Farokhah', 'aff'=>'Institut Teknologi dan Bisnis Asia Malang, Indonesia', 'email'=>'omar.hoerip@asia.ac.id', 
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=pFQaOPQAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=58169746900']
    ]],
    ['name'=>'Maryamah', 'aff'=>'Universitas Airlangga, Indonesia', 'email'=>'winarno@unair.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=i5tuzUwAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=59007149600']
    ]],
    ['name'=>'Muhammad Yusuf', 'aff'=>'Trunojoyo University, Indonesia', 'email'=>'m.faisal.wahono@ub.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=bAviHqgAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=58912361400']
    ]],
    ['name'=>'Nasa Zata Dina', 'aff'=>'Airlangga University, Indonesia', 'email'=>'nasa.zata@unair.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=9tn4U1AAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57209321749']
    ]],
    ['name'=>'Ovilianni Yenty Yuliana', 'aff'=>'Petra Christian University, Indonesia', 'email'=>'anna.sobri@petra.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=xqM8eqMAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=8911041900']
    ]],
    ['name'=>'Randy Cahya Wihandika', 'aff'=>'Universitas Negeri Malang, Indonesia', 'email'=>'nasa@unibraw.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=qpvbsqUAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57191287719']
    ]],
    ['name'=>'Rayi Yanu Tara', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'nasa@unibraw.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=b0MVshoAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=55006268400']
    ]],
    ['name'=>'Ricky Putra Eka', 'aff'=>'Universitas Negeri Surabaya, Indonesia', 'email'=>'mehdi@upnvj.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=cPj-iOIAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56038565900']
    ]],
    ['name'=>'Rika Rokhana', 'aff'=>'Politeknik Negeri Surabaya, Indonesia', 'email'=>'rika.mursyid@upj.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=6SBE6WYAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57189384112']
    ]],
    ['name'=>'Setyawan Ajie Sukarno', 'aff'=>'Universitas Negeri Surabaya, Indonesia', 'email'=>'r.gatot@umn.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=swESeaUAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57215363040']
    ]],
    ['name'=>'Supria', 'aff'=>'Politeknik Negeri Bengkalis, Indonesia', 'email'=>'fauzi@unpam.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=aEf_hbsAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=58856669200']
    ]],
    ['name'=>'Tora Fahrudin', 'aff'=>'Telkom University, Indonesia', 'email'=>'tora@telkomuniversity.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=A4Fg7LoAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56372312500']
    ]],
    ['name'=>'Yeni Anistyasari', 'aff'=>'Universitas Negeri Surabaya, Indonesia', 'email'=>'yeni@unesa.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=IJIEntMAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=53263227700']
    ]],
    ['name'=>'Yutika Amelia Effendi', 'aff'=>'Universitas Airlangga, Indonesia', 'email'=>'reza@unair.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=53263227700'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=53263227700']
    ]],
    ['name'=>'Abdul Munif', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'abdul.munif@its.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=-MopiAUAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=18042191800']
    ]],
    ['name'=>'Adhatus Solichah Ahmadiyah', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'galing@its.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=SFvWI3IAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=SFvWI3IAAAAJ']
    ]],
    ['name'=>'Ahmad Saikhu', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'megap@its.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=g3SEGgkAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56165675200']
    ]],
    ['name'=>'Agus Budi Raharjo', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'listiana@ums.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=fedXruUAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57196345296']
    ]],
    ['name'=>'Agus Zainal Arifin', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'hadi@pertamina.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=-5mgvWsAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=36778184500']
    ]],
    ['name'=>'Aldinata Rizky Revanda', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'diana@its.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=R3VTngMAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57221629470']
    ]],
    ['name'=>'Anny Yuniarti', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'fidy@technopreneur.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=4xdLDsMAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=55701533100']
    ]],
    ['name'=>'Ary Shiddiqi', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'ary.shiddiqi@its.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=mWfFy3gAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57194103723']
    ]],
    ['name'=>'Arya Yudhi Wijaya', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'devrandi@its.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=9EtxTt4AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=55946553700']
    ]],
    ['name'=>'Bagus Jati Santoso', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'santoso@its.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=quCDcaIAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56287312900']
    ]],
    ['name'=>'Baskoro Adi Pratomo', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'baskoro@its.ac.id',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=9KAAnFoAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56131606900https://www.scopus.com/authid/detail.uri?authorId=56131606900']
    ]],
    ['name'=>'Bilqis Amaliah', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'bilqisamaliah03@gmail.com',  
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=9vF7m6gAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=43260972600']
    ]],
    ['name'=>'Bintang Nuralamsyah', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'bintangnuralamsyah13@gmail.com',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=Kry1s60AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57959693900']
    ]],
    ['name'=>'Chastine Fatichah', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'c.fatichah@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=_Dd7x80AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=35811948800']
    ]],
    ['name'=>'Daniel Oranova Siahaan', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'daniel.siahaan@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?user=cqAHkJ4AAAAJ&hl=en'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=35849297000']
    ]],
    ['name'=>'Darlis Herumurti', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'darlis@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=J1uEWHAAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=55489397100']
    ]],
    ['name'=>'Diana Purwitasari', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'diana@cs.its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=ekvoWE4AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=23493277700']
    ]],
    ['name'=>'Dini Adri Navastara', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'muhammadadri@gmail.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=RHRa-DoAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57133191900']
    ]],
    ['name'=>'Dwi Sunaryono', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'nurindahdwi@gmail.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=t0sbqxQAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56165925000']
    ]],
    ['name'=>'Fajar Baskoro', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'f.baskoro@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=UDuBqmIAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57211329530']
    ]],
    ['name'=>'Hadziq Fabroyir', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'hadziq@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=LVDoaMAAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56022302100']
    ]],
    ['name'=>'Herman Sasongko', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'herman.sasongko@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=lTfsjWcAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56013041900']
    ]],
    ['name'=>'Hudan Studiawan', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'muhammad.hudan@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=e5pVb-wAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=36005028500']
    ]],
    ['name'=>'Iman Kuswardayan', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'kuswardayan@gmail.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=5pmiqLYAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56121718700']
    ]],
    ['name'=>'Imam Wahyudi Farid', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'wahyudifarid@gmail.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=BXlg9GgAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56121718700']
    ]],
    ['name'=>'Kelly Rossa Sungkono', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'rossa@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=B5Jrw5sAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57189996441']
    ]],
    ['name'=>'Moch Nafkhan Alzamzami', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'nafkhan@gmail.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=G4Fe6dYAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=58044883300']
    ]],
    ['name'=>'Muhamad Hilmi Muchtar Aditya Pradana', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'hilmi@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=XP6eU_0AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57222405459']
    ]],
    ['name'=>'Muhammad Riduwan', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'riduwan@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=bsL9UJgAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57215345167']
    ]],
    ['name'=>'Radityo Anggoro', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'radityo.anggoro@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=f3Yzoh4AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=54979609600']
    ]],
    ['name'=>'Ratih Nur Esti Anggraini', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'ratih.anggraini@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?user=E-4j3WIAAAAJ&hl=en'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56596676700']
    ]],
    ['name'=>'Raras Tyasnurita', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'raras@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=Ryw9-YEAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57195407322']
    ]],
    ['name'=>'Rarasamaya Indraswari', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'rarasamaya@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=TEBpO74AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57189056226']
    ]],
    ['name'=>'Retno Aulia Viranti', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'retno.viranti@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=f2_71Q8AAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57188879186']
    ]],
    ['name'=>'Ridho Rahman Hariadi', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'ridho.rahman@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=fTMmoT8AAAAJJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57189056716']
    ]],
    ['name'=>'Rizky Januar Akbar', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'rizky.akbar@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=aT3_o5EAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56437975500']
    ]],
    ['name'=>'Royyana Muslim Ijtihadie', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'royyana@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=G2GX9rwAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=36975529900']
    ]],
    ['name'=>'Sarwosri Sarwosri', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'sarwosri@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=N-dQi2UAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=57053543800']
    ]],
    ['name'=>'Shoffi Izza Sabila', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'shoffi.izza@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?hl=en&user=vzppzfwAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=572005258550']
    ]],
    ['name'=>'Siska Arfiani', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'siska.arfiani@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=7IdqUgEAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=56766258700']
    ]],
    ['name'=>'Siti Rochimah', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'s.rochimah@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=ZihT82EAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=24476646200']
    ]],
    ['name'=>'Surya Sumpeno', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'surya@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=wLI-lTgAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=42462707300']
    ]],
    ['name'=>'Wahyu Suadi', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'wahyu.suadi@its.ac.id',
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=DcIT1PIAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=55963371400']
    ]],
    ['name'=>'Wijayanti Nurul Khotimah', 'aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia', 'email'=>'nurul.khotimah@its.ac.id', 
    'publikasi' => [
      ['label' => 'Google Scholar', 'url' => 'https://scholar.google.co.id/citations?hl=id&user=gwczSzkAAAAJ'],
      ['label' => 'Scopus', 'url' => 'https://www.scopus.com/authid/detail.uri?authorId=54784489700']
    ]]

    ]}


  {foreach from=$members item=editor}
    <div style="flex: 1 1 380px; max-width: 480px; background: white; border: 1px solid #E2E8F0; border-radius: 10px; padding: 20px;">
      <h4 style="font-size: 24px; font-weight: 700; color: #0A1931; margin: 0 0 6px;">{$editor.name}</h4>

      <p style="font-size: 13px; color: #475569; margin: 6px 0 8px;">
        <span style="margin-right: 6px;">
        <svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M7.00437 8C7.41813 8 7.77083 7.85271 8.0625 7.55813C8.35417 7.26354 8.5 6.90937 8.5 6.49562C8.5 6.08187 8.35271 5.72917 8.05812 5.4375C7.76354 5.14583 7.40938 5 6.99563 5C6.58188 5 6.22917 5.14729 5.9375 5.44188C5.64583 5.73646 5.5 6.09063 5.5 6.50438C5.5 6.91813 5.64729 7.27083 5.94187 7.5625C6.23646 7.85417 6.59062 8 7.00437 8ZM7 14.0208C8.65278 12.5347 9.89931 11.1667 10.7396 9.91667C11.5799 8.66667 12 7.54861 12 6.5625C12 5.10417 11.5243 3.89583 10.5729 2.9375C9.62153 1.97917 8.43056 1.5 7 1.5C5.56944 1.5 4.37847 1.97917 3.42708 2.9375C2.47569 3.89583 2 5.10417 2 6.5625C2 7.54861 2.42014 8.66667 3.26042 9.91667C4.10069 11.1667 5.34722 12.5347 7 14.0208ZM7 16C4.81986 14.179 3.19146 12.4877 2.11479 10.926C1.03826 9.36424 0.5 7.90972 0.5 6.5625C0.5 4.70139 1.11806 3.14236 2.35417 1.88542C3.59028 0.628472 5.13542 0 6.98958 0C8.84375 0 10.3924 0.628472 11.6354 1.88542C12.8785 3.14236 13.5 4.70139 13.5 6.5625C13.5 7.90972 12.9653 9.36111 11.8958 10.9167C10.8264 12.4722 9.19444 14.1667 7 16Z" fill="#4A5568"/>
        </svg>
        </span>{$editor.aff}
      </p>

  {if is_array($editor.publikasi)}
        <p style="font-size: 13px; color: #1A5276; margin: 0 0 8px;">
          <span style="margin-right: 6px;">
             <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 14L3.5 11.25V6.25L0 4.5L9 0L18 4.5V11H16.5V5.25L14.5 6.25V11.25L9 14ZM9 7.3125L14.6458 4.5L9 1.6875L3.35417 4.5L9 7.3125ZM9 12.3125L13 10.3125V7L9 9L5 7V10.3125L9 12.3125Z" fill="#4A5568"/>
          </svg>
          </span>

          {foreach from=$editor.publikasi item=pub name=loop}
            <a href="{$pub.url}" target="_blank" rel="noopener" style="color: #4A5568; text-decoration: underline;">
              {$pub.label}
            </a>{if !$smarty.foreach.loop.last} | {/if}
          {/foreach}
        </p>
      {/if}
    
      <p style="font-size: 13px; color: #1A5276; margin: 0;">
        <span style="margin-right: 6px;"><svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M1.5 12C1.0875 12 0.734375 11.8531 0.440625 11.5592C0.146875 11.2653 0 10.9119 0 10.4992V1.49417C0 1.08139 0.146875 0.729167 0.440625 0.4375C0.734375 0.145833 1.0875 0 1.5 0H14.5C14.9125 0 15.2656 0.146944 15.5594 0.440833C15.8531 0.734722 16 1.08806 16 1.50083V10.5058C16 10.9186 15.8531 11.2708 15.5594 11.5625C15.2656 11.8542 14.9125 12 14.5 12H1.5ZM8 7L1.5 3.27083V10.5H14.5V3.27083L8 7ZM8 5.22917L14.5 1.5H1.5L8 5.22917ZM1.5 3.27083V1.5V10.5V3.27083Z" fill="#4A5568"/>
        </svg>
        </span>
        <a href="https://mail.google.com/mail/?view=cm&fs=1&to={$editor.email}" target="_blank" style="color: #4A5568">{$editor.email}</a>

        </p>
    </div>
  {/foreach}
</div>



    <!-- Editorial Board Responsibilities -->
    <div style="margin-top: 60px; background:#EFF6FF; padding: 40px 20px; border-radius: 12px;">
        <h3 style="text-align: center; font-size: 22px; font-weight: 700; color: #1A5276; margin-bottom: 10px; margin:0 0 10px 0;">
        Reviewer Guidelines
        </h3>
        <p style="text-align: center; max-width: 700px; margin: 0 auto 30px; color: #1A5276; font-size: 14px; font-weight:400;">
        Our reviewers play a critical role in maintaining the high quality of articles published in JUTI. Below are the guidelines for conducting reviews.
        </p>

    </div>
  </div>
</main>

{include file="frontend/components/footer.tpl"}
