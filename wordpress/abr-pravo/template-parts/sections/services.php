<?php
/**
 * услуги
 */
?>
<section class="section" id="services" aria-labelledby="services-title">
  <div class="container">
    <div class="section-head" data-reveal>
      <div>
        <span class="eyebrow eyebrow_num"><b>02</b>Услуги</span>
        <h2 class="h2" id="services-title">Чем мы помогаем</h2>
      </div>
      <p class="lead">Работаем с&nbsp;частными лицами и&nbsp;компаниями. Нажмите на&nbsp;услугу, чтобы посмотреть, что входит в&nbsp;работу и&nbsp;сколько она стоит.</p>
    </div>

    <div class="services">
      <button class="card service service_wide" type="button" data-open="service" data-service="consult" data-reveal style="--d:0">
        <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-chat"/></svg></span>
        <h3>Консультации</h3>
        <p>Разбираем ситуацию, изучаем документы и&nbsp;честно оцениваем перспективы. После консультации вы понимаете, какие есть варианты и&nbsp;что делать дальше.</p>
        <span class="service__foot">
          <span class="price"><span class="p-fiz">от&nbsp;500&nbsp;₽</span><span class="p-yur">от&nbsp;1&nbsp;000&nbsp;₽</span></span>
          <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
        </span>
        <span class="service__photo"><img src="<?php echo abr_asset( 'img/photos/step-1.jpg' ); ?>" alt="" width="900" height="600" loading="lazy" decoding="async"></span>
      </button>
      <button class="card service" type="button" data-open="service" data-service="contracts" data-reveal style="--d:70">
        <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-doc"/></svg></span>
        <h3>Договоры</h3>
        <p>Составляем договоры под вашу задачу и&nbsp;проверяем риски до&nbsp;подписания.</p>
        <span class="service__foot">
          <span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;4&nbsp;000&nbsp;₽</span></span>
          <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
        </span>
      </button>
      <button class="card service" type="button" data-open="service" data-service="pretrial" data-reveal style="--d:140">
        <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-mail"/></svg></span>
        <h3>Досудебное урегулирование</h3>
        <p>Претензии и&nbsp;жалобы, которые помогают решить спор без суда.</p>
        <span class="service__foot">
          <span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;5&nbsp;000&nbsp;₽</span></span>
          <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
        </span>
      </button>
      <button class="card service" type="button" data-open="service" data-service="claims" data-reveal style="--d:0">
        <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-pen"/></svg></span>
        <h3>Иски и&nbsp;возражения</h3>
        <p>Исковые заявления, мировые соглашения и&nbsp;возражения на&nbsp;иски.</p>
        <span class="service__foot">
          <span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;8&nbsp;000&nbsp;₽</span></span>
          <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
        </span>
      </button>
      <button class="card service" type="button" data-open="service" data-service="court" data-reveal style="--d:70">
        <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-court"/></svg></span>
        <h3>Ведение дела в&nbsp;суде</h3>
        <p>Полное сопровождение гражданского дела в&nbsp;первой инстанции.</p>
        <span class="service__foot">
          <span class="price"><span class="p-fiz">от&nbsp;30&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;30&nbsp;000&nbsp;₽</span></span>
          <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
        </span>
      </button>
      <button class="card service" type="button" data-open="service" data-service="appeal" data-reveal style="--d:140">
        <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-layers"/></svg></span>
        <h3>Обжалование</h3>
        <p>Апелляционные, кассационные и&nbsp;надзорные жалобы, представительство.</p>
        <span class="service__foot">
          <span class="price"><span class="p-fiz">от&nbsp;5&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;15&nbsp;000&nbsp;₽</span></span>
          <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
        </span>
      </button>
      <button class="card service" type="button" data-open="service" data-service="admin" data-reveal style="--d:210">
        <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-shield"/></svg></span>
        <h3>Административные дела</h3>
        <p>Защита по&nbsp;делам об&nbsp;административных правонарушениях.</p>
        <span class="service__foot">
          <span class="price"><span class="p-fiz">от&nbsp;5&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;15&nbsp;000&nbsp;₽</span></span>
          <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
        </span>
      </button>
      <button class="card service" type="button" data-open="service" data-service="enforce" data-reveal style="--d:280">
        <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-coins"/></svg></span>
        <h3>Исполнительное производство</h3>
        <p>Добиваемся реального исполнения решения суда.</p>
        <span class="service__foot">
          <span class="price"><span class="p-fiz">от&nbsp;5%</span><span class="p-yur">5%</span></span>
          <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
        </span>
      </button>
    </div>
  </div>
</section>
