<template>
    <div class="dropdown dropup">
        <a class="stretched-link" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <slot></slot>
        </a>
        <div class="dropdown-menu shadow-lg">
            <a class="dropdown-item" :href="googleUrl" target="_blank" rel="noopener noreferrer nofollow">
                Google
            </a>
            <a class="dropdown-item" href="#" target="_blank" rel="noopener noreferrer nofollow">
                iCal
            </a>
            <a class="dropdown-item" href="#" target="_blank" rel="noopener noreferrer nofollow">
                Outlook
            </a>
            <a class="dropdown-item" href="#" target="_blank" rel="noopener noreferrer nofollow">
                Yahoo!
            </a>
        </div>
    </div>
</template>

<script>
const GOOGLE_BASE_URL = 'https://www.google.com/calendar/render?action=TEMPLATE';

export default {
    //props: ['title', 'start', 'end', 'location', 'description'],
    props: {
        event: {
            type: Object,
            required: true,
        },
    },

    computed: {
        googleUrl() {
            return GOOGLE_BASE_URL+'&'+this.googleQueryString();
        },
    },

    methods: {
        googleQueryString() {
            return $.param({
                text: this.event.title,
                // dates: this.toGoogleDate(this.start)+'/'+this.toGoogleDate(this.end),
                dates: moment('2018-11-28').format('YYYYMMDD')+'/'+moment('2018-11-28').format('YYYYMMDD'),
                location: 'Ciudad de México',
                details: 'Test Details',
                sprop: ''
            });
        },
    }
};
</script>
