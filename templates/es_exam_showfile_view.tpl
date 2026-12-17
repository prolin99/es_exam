<link href="<{$xoops_url}>/modules/tadtools/bootstrap<{$bootstrap|default:5}>/css/bootstrap.min.css" rel="stylesheet" media="all">
<link href="<{$xoops_url}>/modules/tadtools/css/font-awesome/css/font-awesome.min.css" rel="stylesheet" media="all">
<link href="<{$xoops_url}>/modules/es_exam/css/module.css" rel="stylesheet" media="all">

<div class="container-fluid mod-esexam-viewer">
  <{if $file_mode|default:'' == 'picture'}>
    <div class="row" id="w">
      <div class="col-12 text-center">
        <img class="img-fluid" src="<{$file}>" alt="<{$all.sit_id|default:''}>號學生作品圖片 <{$all.file_name|default:''|escape}>">
      </div>
      <{if $all.memo_plain|default:''}>
        <div class="col-12 mt-3 text-center">
          <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
        </div>
      <{/if}>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'youtube'}>
    <div class="row" id="w">
      <div class="col-12 text-center">
        <div class="esexam-ratio-16x9 mx-auto" style="max-width: 720px;">
          <iframe src="https://www.youtube.com/embed/<{$all.project_id}>"
                  title="YouTube 學生作品影片 <{$all.project_id|escape}>"
                  allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen></iframe>
        </div>
        <{if $all.memo_plain|default:''}>
          <div class="mt-3">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'tinkercad'}>
    <div class="row" id="w">
      <div class="col-12 text-center">
        <iframe width="725"
                height="453"
                style="max-width:100%;"
                title="Tinkercad 3D 學生作品 <{$all.project_id|escape}>"
                src="https://www.tinkercad.com/embed/<{$all.project_id}>?editbtn=1"></iframe>
        <{if $all.memo_plain|default:''}>
          <div class="mt-3">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'scratch3'}>
    <div class="row">
      <div class="col-12 text-center">
        <iframe allowfullscreen
                height="536"
                width="725"
                style="max-width:100%; border:0;"
                title="Scratch 作品播放器"
                src="./play_scratch.php?asfsn=<{$asfsn}>"></iframe>
        <p class="mt-2">
          <a href="<{$file}>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener noreferrer">
            <i class="fa fa-download" aria-hidden="true"></i> 下載原始作品檔（另開新視窗）
          </a>
        </p>
        <{if $all.memo_plain|default:''}>
          <div class="mt-2">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'scratchWeb'}>
    <div class="row">
      <div class="col-12 text-center">
        <p>
          Scratch 一套使用拖拉拼湊就可以寫程式的工具。
          <a href="https://scratch.mit.edu/" target="_blank" rel="noopener noreferrer">官方網站（另開新視窗）</a>
        </p>
        <iframe allowfullscreen
                height="536"
                width="658"
                style="max-width:100%; border:0;"
                title="Scratch 線上作品 <{$all.project_id|escape}>"
                src="https://scratch.mit.edu/projects/<{$all.project_id}>/embed/"></iframe>
        <p class="mt-2">
          <a href="https://scratch.mit.edu/projects/<{$all.project_id}>/" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener noreferrer">
            原站展示（另開新視窗）
          </a>
        </p>
        <{if $all.memo_plain|default:''}>
          <div class="mt-2">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'flash'}>
    <div class="row" id="w">
      <div class="col-12 text-center">
        <div id="flashContentdoc" class="mb-3">
          <a href="<{$file}>" class="btn btn-outline-primary btn-sm">
            <i class="fa fa-download" aria-hidden="true"></i> 作品下載
          </a>
          <{if $all.memo_plain|default:''}>
            <div class="mt-2">
              使用說明：<span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
            </div>
          <{/if}>
        </div>
        <div id="flashContent" class="alert alert-warning">
          現代瀏覽器已停止支援 Flash 播放器，請下載檔案或改用支援的格式檢視。
          <div class="mt-2">
            <img src="./images/flash_start.png" alt="Flash 啟用提示圖示" class="img-fluid">
          </div>
        </div>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'pdf'}>
    <div class="row" id="w">
      <div class="col-12 text-center">
        <div id="pdfContent" class="mb-3">
          <a href="<{$file}>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener noreferrer">
            <i class="fa fa-download" aria-hidden="true"></i> 下載 PDF 檔案（另開新視窗）
          </a>
          <{if $all.memo_plain|default:''}>
            <div class="mt-2">
              <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
            </div>
          <{/if}>
        </div>
        <div class="esexam-ratio-16x9">
          <object data="<{$file}>" type="application/pdf" title="PDF 學生作品預覽">
            <p>
              您的瀏覽器不支援內嵌檢視 PDF，請直接
              <a href="<{$file}>" target="_blank" rel="noopener noreferrer">下載 PDF 檔案（另開新視窗）</a>。
            </p>
          </object>
        </div>
      </div>
    </div>
  <{/if}>
</div>
