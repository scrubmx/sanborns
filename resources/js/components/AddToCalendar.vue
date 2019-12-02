<template>
    <div class="dropdown dropup">
        <a class="stretched-link" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <slot></slot>
        </a>
        <div class="dropdown-menu shadow-lg">
            <a class="dropdown-item" :href="googleUrl" target="_blank" rel="noopener noreferrer nofollow">
                <svg class="text-black-50 mt-n1" height="15" width="15" viewBox="0 0 13 13" xmlns="http://www.w3.org/2000/svg">
                    <path fill="currentColor" d="M12.0489 6.74632C12.0489 9.95004 9.85495 12.23 6.615 12.23C3.50864 12.23 1 9.72136 1 6.615C1 3.50864 3.50864 1 6.615 1C8.12743 1 9.39986 1.55471 10.3802 2.46941L8.85194 3.93882C6.85273 2.00979 3.13506 3.45883 3.13506 6.615C3.13506 8.57346 4.69956 10.1606 6.615 10.1606C8.83836 10.1606 9.67155 8.56667 9.80287 7.74026H6.615V5.80898H11.9606C12.0126 6.09652 12.0489 6.37274 12.0489 6.74632Z"></path>
                </svg>
                <span class="ml-2">Google</span>
            </a>
            <a class="dropdown-item" :href="iCalUrl" download="experience.ics" target="_self" rel="noopener noreferrer nofollow">
                <svg class="text-black-50 mt-n1"  width="15" height="15" viewBox="0 0 13 13" xmlns="http://www.w3.org/2000/svg">
                    <path fill="currentColor" d="M10.0283 6.79057C10.0225 5.73771 10.4988 4.94303 11.4627 4.35779C10.9234 3.58607 10.1086 3.16148 9.03279 3.07828C8.01434 2.99795 6.90123 3.67213 6.49385 3.67213C6.06352 3.67213 5.07664 3.10697 4.30205 3.10697C2.70123 3.13279 1 4.38361 1 6.92828C1 7.67992 1.1377 8.45642 1.41311 9.25779C1.78033 10.3107 3.10574 12.8926 4.48852 12.8496C5.21148 12.8324 5.72213 12.3361 6.66311 12.3361C7.57541 12.3361 8.04877 12.8496 8.85492 12.8496C10.2492 12.8295 11.4484 10.4828 11.7984 9.42705C9.92787 8.54631 10.0283 6.84508 10.0283 6.79057V6.79057ZM8.40451 2.07992C9.1877 1.15041 9.11598 0.304098 9.09303 0C8.40164 0.0401639 7.60123 0.470492 7.14508 1.00123C6.64303 1.56926 6.34754 2.27213 6.41066 3.06393C7.15943 3.12131 7.84221 2.73689 8.40451 2.07992V2.07992Z"></path>
                </svg>
                <span class="ml-2">iCal</span>
            </a>
            <a class="dropdown-item" :href="outlookUrl" target="_blank" rel="noopener noreferrer nofollow">
                <svg class="text-black-50 mt-n1" height="15" width="15"  viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill="currentColor" d="M2.38419e-07 2.51714L4.48504 1.89594V6.25174H2.38419e-07V2.51714ZM2.38419e-07 10.4872L4.48504 11.1084V6.80665H2.38419e-07V10.4872V10.4872ZM4.97849 11.1747L10.9439 12.0022V6.80665H4.97849V11.1747V11.1747ZM4.97849 1.82964V6.25174H10.9439V1.00219L4.97849 1.82964V1.82964Z"></path>
                </svg>
                <span class="ml-2">Outlook</span>
            </a>
            <a class="dropdown-item" :href="yahooUrl" target="_blank" rel="noopener noreferrer nofollow">
                <svg class="text-black-50 mt-n1" height="15" width="14" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill="currentColor" d="M7.12318 6.27344L7.21205 11C6.92989 10.9527 6.68995 10.9162 6.49445 10.9162C6.30783 10.9162 6.06788 10.9527 5.77685 11L5.86571 6.27344C4.64379 4.23672 3.41298 2.04531 2 0C2.26438 0.0666016 2.51098 0.0837891 2.7376 0.0837891C2.93755 0.0837891 3.19082 0.0666016 3.49519 0C4.40385 1.55117 5.31918 2.97988 6.49445 4.84473C7.32313 3.52129 8.51839 1.74883 9.49148 0C9.73809 0.0623047 9.98025 0.0837891 10.2224 0.0837891C10.4779 0.0837891 10.7378 0.0623047 11 0C10.2357 1.0291 8.07628 4.65996 7.12318 6.27344Z"></path>
                </svg>
                <span class="ml-2">Yahoo!</span>
            </a>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        event: {
            type: Object,
            required: true,
        },
        organizer: {
            type: Object,
            required: true,
        }
    },

    computed: {
        googleUrl() {
            return 'https://www.google.com/calendar/render?action=TEMPLATE&'+this.googleQueryString();
        },
        outlookUrl() {
            return 'http://calendar.live.com/calendar/calendar.aspx?rru=addevent&'+this.outlookQueryString();
        },
        yahooUrl() {
            return 'https://calendar.yahoo.com/?v=60&'+this.yahooQueryString();
        },
        iCalUrl() {
            return encodeURI('data:text/calendar;charset=utf8,'+this.iCalDocument());
        },
    },

    methods: {
        toDateTime(date) {
            return moment(date, 'YYYY-MM-DD HH:mm:ss').format('YMMDD\THHmmss');
        },
        queryString(object) {
            return Object.keys(object)
                .map((key) => key + '=' + encodeURIComponent(object[key]))
                .join('&');
        },
        googleQueryString() {
            return this.queryString({
                text: this.event.title,
                dates: this.toDateTime(this.event.expires_at) + '/' + this.toDateTime(this.event.expires_at),
                location: this.event.location,
                details: this.event.excerpt,
                sprop: ''
            });
        },
        outlookQueryString() {
            return this.queryString({
                summary : this.event.title,
                dtstart : this.toDateTime(this.event.expires_at),
                dtend : this.toDateTime(this.event.expires_at),
                location : this.event.location,
                description : this.event.excerpt
            });
        },
        yahooQueryString() {
            return this.queryString({
                title : this.event.title,
                st : this.toDateTime(this.event.expires_at),
                et : this.toDateTime(this.event.expires_at),
                in_loc : this.event.location,
                desc : this.event.exc
            });
        },
        iCalDocument() {
            return [
                'BEGIN:VCALENDAR',
                'VERSION:2.0',
                'BEGIN:VEVENT',
                'URL:' + document.URL,
                'LOCATION;LANGUAGE=es-MX',
                'ORGANIZER;CN='+ this.organizer.name +':MAILTO:' + this.organizer.mail,
                'DTSTART:' + this.toDateTime(this.event.expires_at),
                'DTEND:' + this.toDateTime(this.event.expires_at),
                'SUMMARY:' + this.event.title,
                'DESCRIPTION:' + this.event.excerpt,
                'LOCATION:' + this.event.location,
                'END:VEVENT',
                'END:VCALENDAR'
            ].join('\n');
        }
    },
};
</script>
