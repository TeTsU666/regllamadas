(function (factory) {
    if (typeof define === 'function' && define.amd) {
        define(['jquery', 'moment'], factory);
    }
    else {
        factory(jQuery, moment);
    }
})(function ($, moment) {

    (function () {
        var fc = $.fullCalendar;

        fc.locale("es", {
            buttonText: {
                month: "Mes",
                week: "Semana",
                day: "Día",
                list: "Agenda"
            },
            allDayText: "Todo el día",
            eventLimitText: "más",
            noEventsMessage: "No hay eventos para mostrar",
            weekNumberTitle: "Sm"
        });
    })();

});
