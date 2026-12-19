<?php
/**
 * Booking form ("Заказать мероприятие").
 *
 * @package StudioKiss
 */

$uid = wp_unique_id( 'bf-' );
?>
<form class="booking-form" data-booking-form novalidate>
	<div class="booking-form__grid">
		<div class="field field--full">
			<label class="field__label" for="<?php echo esc_attr( $uid ); ?>-event"><?php esc_html_e( 'Мероприятие', 'studiokiss' ); ?> <span class="field__req">*</span></label>
			<div class="select-wrap">
				<select class="field__control" id="<?php echo esc_attr( $uid ); ?>-event" name="event" required>
					<option value="" selected disabled><?php esc_html_e( 'Выберите формат мероприятия', 'studiokiss' ); ?></option>
					<option value="Свадебная фотосессия"><?php esc_html_e( 'Свадебная фотосессия', 'studiokiss' ); ?></option>
					<option value="Семейная фотосессия"><?php esc_html_e( 'Семейная фотосессия', 'studiokiss' ); ?></option>
					<option value="Портретная съёмка"><?php esc_html_e( 'Портретная съёмка', 'studiokiss' ); ?></option>
					<option value="Детская фотосессия"><?php esc_html_e( 'Детская фотосессия', 'studiokiss' ); ?></option>
					<option value="Праздник в студии"><?php esc_html_e( 'Праздник в студии', 'studiokiss' ); ?></option>
					<option value="Видеосъёмка мероприятия"><?php esc_html_e( 'Видеосъёмка мероприятия', 'studiokiss' ); ?></option>
					<option value="Другое"><?php esc_html_e( 'Другое / пока не определился(ась)', 'studiokiss' ); ?></option>
				</select>
			</div>
		</div>

		<div class="field">
			<label class="field__label" for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'ФИО', 'studiokiss' ); ?> <span class="field__req">*</span></label>
			<input class="field__control" type="text" id="<?php echo esc_attr( $uid ); ?>-name" name="name" placeholder="<?php esc_attr_e( 'Иванова Анна Сергеевна', 'studiokiss' ); ?>" autocomplete="name" required>
		</div>

		<div class="field">
			<label class="field__label" for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Телефон', 'studiokiss' ); ?> <span class="field__req">*</span></label>
			<input class="field__control" type="tel" id="<?php echo esc_attr( $uid ); ?>-phone" name="phone" placeholder="+7 (___) ___-__-__" autocomplete="tel" inputmode="tel" required>
		</div>

		<div class="field">
			<label class="field__label" for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Электронная почта', 'studiokiss' ); ?> <span class="field__req">*</span></label>
			<input class="field__control" type="email" id="<?php echo esc_attr( $uid ); ?>-email" name="email" placeholder="anna@example.ru" autocomplete="email" required>
		</div>

		<div class="field">
			<label class="field__label" for="<?php echo esc_attr( $uid ); ?>-date"><?php esc_html_e( 'Предполагаемая дата', 'studiokiss' ); ?> <span class="field__req">*</span></label>
			<input class="field__control" type="date" id="<?php echo esc_attr( $uid ); ?>-date" name="date" required>
		</div>
	</div>

	<div class="hp-field" aria-hidden="true">
		<label for="<?php echo esc_attr( $uid ); ?>-website"><?php esc_html_e( 'Не заполняйте это поле', 'studiokiss' ); ?></label>
		<input type="text" id="<?php echo esc_attr( $uid ); ?>-website" name="website" tabindex="-1" autocomplete="off">
	</div>

	<div class="booking-form__footer">
		<button class="btn btn--primary booking-form__submit" type="submit">
			<span class="booking-form__submit-text"><?php esc_html_e( 'Отправить', 'studiokiss' ); ?></span>
			<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
		<p class="booking-form__note"><?php esc_html_e( 'Нажимая «Отправить», вы соглашаетесь на обработку персональных данных. Мы не передаём контакты третьим лицам.', 'studiokiss' ); ?></p>
	</div>

	<p class="form-status" data-form-status role="alert" hidden></p>
</form>

<div class="booking-success" data-booking-success hidden>
	<span class="booking-success__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<h3 class="booking-success__title"><?php esc_html_e( 'Спасибо! Заявка отправлена', 'studiokiss' ); ?></h3>
	<p class="booking-success__text"><?php esc_html_e( 'Менеджер свяжется с вами в течение 15 минут в рабочее время, чтобы уточнить детали и забронировать удобную дату.', 'studiokiss' ); ?></p>
	<button class="btn btn--outline" type="button" data-booking-reset><?php esc_html_e( 'Отправить ещё одну заявку', 'studiokiss' ); ?></button>
</div>
