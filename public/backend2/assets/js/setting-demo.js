"use strict";

$(function () {
    var bodyBgFullColor = localStorage.getItem("bodyBackgroundFullColor");
    if (bodyBgFullColor) {
        $("body").attr("data-background-full", bodyBgFullColor);
        $(".changeBodyBackgroundFullColor").removeClass("selected");
        $(
            '.changeBodyBackgroundFullColor[data-color="' +
                bodyBgFullColor +
                '"]'
        ).addClass("selected");
    }

    var logoHeaderColor = localStorage.getItem("logoHeaderColor");
    if (logoHeaderColor) {
        $(".logo-header").attr("data-background-color", logoHeaderColor);
        $(".changeLogoHeaderColor").removeClass("selected");
        $(
            '.changeLogoHeaderColor[data-color="' + logoHeaderColor + '"]'
        ).addClass("selected");
        customCheckColor();
    }

    var topBarColor = localStorage.getItem("topBarColor");
    if (topBarColor) {
        $(".main-header .navbar-header").attr(
            "data-background-color",
            topBarColor
        );
        $(".changeTopBarColor").removeClass("selected");
        $('.changeTopBarColor[data-color="' + topBarColor + '"]').addClass(
            "selected"
        );
    }

    var sideBarColor = localStorage.getItem("sideBarColor");
    if (sideBarColor) {
        $(".sidebar").attr("data-background-color", sideBarColor);
        $(".changeSideBarColor").removeClass("selected");
        $('.changeSideBarColor[data-color="' + sideBarColor + '"]').addClass(
            "selected"
        );
    }

    var bodyBgColor = localStorage.getItem("bodyBackgroundColor");
    if (bodyBgColor) {
        $("body").attr("data-background-color", bodyBgColor);
        $(".changeBackgroundColor").removeClass("selected");
        $('.changeBackgroundColor[data-color="' + bodyBgColor + '"]').addClass(
            "selected"
        );
    }

    if (typeof layoutsColors === "function") layoutsColors();
    if (typeof getCheckmark === "function") getCheckmark();
});

$(window).resize(function () {
    $(window).width();
});

getCheckmark();

$(".changeBodyBackgroundFullColor").on("click", function () {
    var color = $(this).attr("data-color");
    if (color == "default") {
        $("body").removeAttr("data-background-full");
        localStorage.removeItem("bodyBackgroundFullColor");
    } else {
        $("body").attr("data-background-full", color);
        localStorage.setItem("bodyBackgroundFullColor", color);
    }

    $(this)
        .parent()
        .find(".changeBodyBackgroundFullColor")
        .removeClass("selected");
    $(this).addClass("selected");
    if (typeof layoutsColors === "function") layoutsColors();
    if (typeof getCheckmark === "function") getCheckmark();
});

$(".changeLogoHeaderColor").on("click", function () {
    var color = $(this).attr("data-color");
    if (color == "default") {
        $(".logo-header").removeAttr("data-background-color");
        localStorage.removeItem("logoHeaderColor");
    } else {
        $(".logo-header").attr("data-background-color", color);
        localStorage.setItem("logoHeaderColor", color);
    }

    $(this).parent().find(".changeLogoHeaderColor").removeClass("selected");
    $(this).addClass("selected");
    if (typeof customCheckColor === "function") customCheckColor();
    if (typeof layoutsColors === "function") layoutsColors();
    if (typeof getCheckmark === "function") getCheckmark();
});

$(".changeTopBarColor").on("click", function () {
    var color = $(this).attr("data-color");
    if (color == "default") {
        $(".main-header .navbar-header").removeAttr("data-background-color");
        localStorage.removeItem("topBarColor");
    } else {
        $(".main-header .navbar-header").attr("data-background-color", color);
        localStorage.setItem("topBarColor", color);
    }

    $(this).parent().find(".changeTopBarColor").removeClass("selected");
    $(this).addClass("selected");
    if (typeof layoutsColors === "function") layoutsColors();
    if (typeof getCheckmark === "function") getCheckmark();
});

$(".changeSideBarColor").on("click", function () {
    var color = $(this).attr("data-color");
    if (color == "default") {
        $(".sidebar").removeAttr("data-background-color");
        localStorage.removeItem("sideBarColor");
    } else {
        $(".sidebar").attr("data-background-color", color);
        localStorage.setItem("sideBarColor", color);
    }

    $(this).parent().find(".changeSideBarColor").removeClass("selected");
    $(this).addClass("selected");
    if (typeof layoutsColors === "function") layoutsColors();
    if (typeof getCheckmark === "function") getCheckmark();
});

$(".changeBackgroundColor").on("click", function () {
    var color = $(this).attr("data-color");
    $("body").removeAttr("data-background-color");
    $("body").attr("data-background-color", color);
    localStorage.setItem("bodyBackgroundColor", color);
    $(this).parent().find(".changeBackgroundColor").removeClass("selected");
    $(this).addClass("selected");
    if (typeof getCheckmark === "function") getCheckmark();
});

function customCheckColor() {
    var logoHeader = $(".logo-header").attr("data-background-color");
    $(".logo-header .navbar-brand").attr({
        "src": "/backend2/assets/img/lucky_logo.jpg",
        "height": "70"
    });
}

var toggle_customSidebar = false,
    custom_open = 0;

if (!toggle_customSidebar) {
    var toggle = $(".custom-template .custom-toggle");

    toggle.on("click", function () {
        if (custom_open == 1) {
            $(".custom-template").removeClass("open");
            toggle.removeClass("toggled");
            custom_open = 0;
        } else {
            $(".custom-template").addClass("open");
            toggle.addClass("toggled");
            custom_open = 1;
        }
    });
    toggle_customSidebar = true;
}

function getCheckmark() {
    var checkmark = `<i class="gg-check"></i>`;
    $(".btnSwitch").find("button").empty();
    $(".btnSwitch").find("button.selected").append(checkmark);
}
