<?php
/**
 * Template Name: О нас
 *
 * @package StudioKiss
 */

get_header();

studiokiss_page_hero(
	array(
		'eyebrow' => __( 'StudioKiss', 'studiokiss' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Тёплое пространство в центре Москвы, где бережно относятся к вашим историям и помогают чувствовать себя перед камерой естественно.', 'studiokiss' ),
	)
);
?>

<section class="section section--paper about-intro">
	<div class="container about-intro__grid">
		<div class="about-intro__media" data-reveal>
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'sk-portrait', array( 'class' => 'about-intro__img', 'alt' => get_the_title() ) ); ?>
			<?php else : ?>
				<img class="about-intro__img" src="<?php echo esc_url( studiokiss_image_uri( 'about.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Фотограф студии StudioKiss', 'studiokiss' ); ?>" loading="lazy" width="1000" height="1250">
			<?php endif; ?>
			<div class="about-intro__badge">
				<strong>5+</strong>
				<span><?php esc_html_e( 'лет создаём истории', 'studiokiss' ); ?></span>
			</div>
		</div>

		<div class="about-intro__content" data-reveal>
			<p class="eyebrow"><?php esc_html_e( 'Наша философия', 'studiokiss' ); ?></p>
			<h2 class="section__title"><?php esc_html_e( 'Искренность важнее идеальных поз', 'studiokiss' ); ?></h2>
			<p class="about-intro__lead"><?php esc_html_e( 'StudioKiss появилась из простой идеи: фотографии должны хранить не только красивые декорации, но и настоящие эмоции. Поэтому мы не торопим, не заставляем улыбаться «по команде» и всегда оставляем место для спонтанности.', 'studiokiss' ); ?></p>
			<p><?php esc_html_e( 'Мы сами проектируем пространство, подбираем свет, реквизит и декор, а перед съёмкой подробно обсуждаем ваши ожидания. За пять лет мы провели более 1500 съёмок — от камерных семейных утр до больших свадебных вечеров — и каждый раз находим особый ключ к нашим гостям.', 'studiokiss' ); ?></p>
			<p><?php esc_html_e( 'В команде — фотографы, видеограф, стилист по образам и координатор. Мы рядом на каждом этапе: помогаем выбрать студию, продумать тайминг, подготовить образы и, конечно, поддерживаем перед камерой.', 'studiokiss' ); ?></p>

			<div class="about-stats">
				<div class="about-stats__item"><strong>5+</strong><span><?php esc_html_e( 'лет опыта', 'studiokiss' ); ?></span></div>
				<div class="about-stats__item"><strong>1500+</strong><span><?php esc_html_e( 'съёмок в год', 'studiokiss' ); ?></span></div>
				<div class="about-stats__item"><strong>3</strong><span><?php esc_html_e( 'интерьерные студии', 'studiokiss' ); ?></span></div>
				<div class="about-stats__item"><strong>4.9</strong><span><?php esc_html_e( 'средняя оценка', 'studiokiss' ); ?></span></div>
			</div>

			<p class="about-intro__sign">
				<strong><?php esc_html_e( 'Анна Кислова', 'studiokiss' ); ?></strong>
				<span><?php esc_html_e( 'основатель и главный фотограф StudioKiss', 'studiokiss' ); ?></span>
			</p>
		</div>
	</div>
</section>

<section class="section section--cream about-values" aria-labelledby="about-values-title">
	<div class="container">
		<div class="section__head section__head--center">
			<p class="eyebrow"><?php esc_html_e( 'Принципы', 'studiokiss' ); ?></p>
			<h2 class="section__title" id="about-values-title"><?php esc_html_e( 'Почему гости возвращаются', 'studiokiss' ); ?></h2>
		</div>
		<div class="values-grid">
			<article class="value-card" data-reveal>
				<span class="value-card__num">01</span>
				<h3 class="value-card__title"><?php esc_html_e( 'Бережность', 'studiokiss' ); ?></h3>
				<p><?php esc_html_e( 'Работаем в комфортном для вас темпе. Подсказываем, поддерживаем и никогда не торопим — особенно с детьми.', 'studiokiss' ); ?></p>
			</article>
			<article class="value-card" data-reveal>
				<span class="value-card__num">02</span>
				<h3 class="value-card__title"><?php esc_html_e( 'Живые эмоции', 'studiokiss' ); ?></h3>
				<p><?php esc_html_e( 'Создаём ситуации, в которых хочется искренне смеяться и обниматься. Именно такие кадры хочется пересматривать.', 'studiokiss' ); ?></p>
			</article>
			<article class="value-card" data-reveal>
				<span class="value-card__num">03</span>
				<h3 class="value-card__title"><?php esc_html_e( 'Внимание к деталям', 'studiokiss' ); ?></h3>
				<p><?php esc_html_e( 'Свет, фон, реквизит, образы и тайминг — продумываем всё заранее, чтобы в день съёмки вам оставалось только наслаждаться.', 'studiokiss' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section cta-band">
	<div class="container cta-band__inner">
		<div>
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Давайте познакомимся', 'studiokiss' ); ?></p>
			<h2 class="section__title section__title--light"><?php esc_html_e( 'Хотите увидеть студию вживую?', 'studiokiss' ); ?></h2>
			<p class="cta-band__text"><?php esc_html_e( 'Приезжайте на экскурсию или сразу бронируйте дату — покажем пространство, обсудим идею и подберём формат съёмки.', 'studiokiss' ); ?></p>
		</div>
		<div class="cta-band__actions">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>"><?php esc_html_e( 'Заказать мероприятие', 'studiokiss' ); ?></a>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( studiokiss_page_url( 'contacts' ) ); ?>"><?php esc_html_e( 'Контакты', 'studiokiss' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
