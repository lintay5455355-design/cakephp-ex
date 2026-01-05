<?php
/**
 * Grok Index View
 *
 * PHP 5
 *
 * @package       app.View.Grok
 */
echo $this->Html->css('grok');
?>
<div class="grok index">
	<h2><?php echo __('Grok - System Understanding'); ?></h2>
	
	<p class="grok-intro">
		<?php echo __('Welcome to the Grok page! "Grok" means to understand something deeply and intuitively.'); ?>
	</p>
	
	<h3><?php echo __('System Information'); ?></h3>
	
	<table class="system-info">
		<tr>
			<th><?php echo __('Property'); ?></th>
			<th><?php echo __('Value'); ?></th>
		</tr>
		<?php foreach ($systemInfo as $key => $value): ?>
		<tr>
			<td><strong><?php echo h(Inflector::humanize($key)); ?></strong></td>
			<td><?php echo h($value); ?></td>
		</tr>
		<?php endforeach; ?>
	</table>
	
	<div class="grok-message">
		<h3><?php echo __('What does it mean to Grok?'); ?></h3>
		<p>
			<?php echo __('The term "grok" comes from Robert A. Heinlein\'s science fiction novel "Stranger in a Strange Land" (1961). 
			It means to understand something so thoroughly that the observer becomes a part of the observed—to merge, blend, 
			intermarry, lose identity in group experience.'); ?>
		</p>
		<p>
			<?php echo __('In modern usage, to grok something is to understand it intuitively or by empathy, 
			to establish rapport with something, or to empathize or communicate sympathetically with it.'); ?>
		</p>
	</div>
	
	<div class="actions">
		<h3><?php echo __('Actions'); ?></h3>
		<ul>
			<li><?php echo $this->Html->link(__('Back to Home'), '/'); ?></li>
			<li><?php echo $this->Html->link(__('View Pages'), array('controller' => 'pages', 'action' => 'display', 'home')); ?></li>
		</ul>
	</div>
</div>
