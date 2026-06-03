# Therabby Gaze Click Practice

A WordPress-embedded browser prototype for practicing “find, wait, and select” interactions before gaze input or alternative input use.

This prototype does not perform real gaze estimation or eye tracking.

## Overview

Gaze Click Practice presents a target on the screen.  
The user finds the target, waits for the required dwell time, and selects it by mouse, touch, or keyboard.

The app records reaction time, center error, dwell success, target position, and trial status.  
CSV export is available for simple review.

## Intended Use

This prototype is intended for:

- explaining gaze input or alternative input tasks
- practicing “find, wait, and select” interactions
- comparing input methods such as mouse, touch, and keyboard
- observing reaction variability in short trials
- occupational therapy education and clinical discussion

## Not Intended For

This prototype is not intended for:

- diagnosis
- treatment effect evaluation
- medical device use
- formal gaze input assessment
- automatic eye tracking

## Features

- Mouse, touch, and keyboard input
- Adjustable trial count
- Adjustable target size
- Adjustable dwell time
- Reaction time recording
- Center error recording
- Trial log display
- CSV export

## WordPress Usage

Place `app-gaze-click-practice.php` in your WordPress theme or child theme and include it from a page template.

Example:

```php
<?php get_template_part('app-gaze-click-practice'); ?>
