# Widgets

[Русская версия](README.ru.md) · [Units](../units/README.md) · [Public templates](../user-area/README.md)

This directory is reserved for future widgets. Eleanor CMS does not implement widgets yet.

## Purpose

A widget supplements a page. For example, a widget could display exchange rates alongside a news article. On the exchange rates page, the unit itself provides those same rates.

## Conventions for future widgets

1. Pick a spot in the page template. Keep the heading, wrapper and markup for the values in the template.
2. If the widget needs data, put a PHP file in this directory and have it return the values to the template. Plain text needs no separate handler.
3. Decide what to do if the source is unavailable. For example, show the last known rates with the date of the last update or omit the block. The article should load either way.

## Cache

The widget decides how long its data stays current. We recommend the key prefix `widget_NAME_`, where `NAME` is the widget name.

For example, `widget_rates_EUR_UAH` includes both currencies. If you change the heading colour, should you have to fetch the rates again?
