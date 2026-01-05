<?php
/**
 * Grok Index View
 *
 * PHP 5
 *
 * @package       app.View.Grok
 */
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

<style>
.grok.index {
	max-width: 900px;
	margin: 20px auto;
	padding: 20px;
	font-family: Arial, sans-serif;
}

.grok.index h2 {
	color: #333;
	border-bottom: 2px solid #0066cc;
	padding-bottom: 10px;
	margin-bottom: 20px;
}

.grok.index h3 {
	color: #0066cc;
	margin-top: 25px;
	margin-bottom: 15px;
}

.grok-intro {
	background-color: #f0f8ff;
	padding: 15px;
	border-left: 4px solid #0066cc;
	margin-bottom: 25px;
	font-size: 1.1em;
}

.system-info {
	width: 100%;
	border-collapse: collapse;
	margin-bottom: 25px;
	background-color: white;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.system-info th,
.system-info td {
	padding: 12px;
	text-align: left;
	border-bottom: 1px solid #ddd;
}

.system-info th {
	background-color: #0066cc;
	color: white;
	font-weight: bold;
}

.system-info tr:hover {
	background-color: #f5f5f5;
}

.grok-message {
	background-color: #fffef0;
	padding: 20px;
	border-radius: 5px;
	border: 1px solid #e0e0a0;
	margin: 25px 0;
}

.grok-message p {
	line-height: 1.6;
	margin-bottom: 10px;
}

.actions {
	margin-top: 30px;
	padding: 15px;
	background-color: #f9f9f9;
	border-radius: 5px;
}

.actions ul {
	list-style: none;
	padding: 0;
}

.actions li {
	margin: 10px 0;
}

.actions a {
	color: #0066cc;
	text-decoration: none;
	font-weight: bold;
	padding: 8px 12px;
	display: inline-block;
	border: 1px solid #0066cc;
	border-radius: 3px;
	transition: all 0.3s;
}

.actions a:hover {
	background-color: #0066cc;
	color: white;
}
</style>
