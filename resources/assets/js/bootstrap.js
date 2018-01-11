import qs from 'qs'
import React from 'react'

window._ = require('lodash');

/**
 * We'll load jQuery and the Bootstrap jQuery plugin which provides support
 * for JavaScript based Bootstrap features such as modals and tabs. This
 * code may be modified to fit the specific needs of your application.
 */

try {
    window.$ = window.jQuery = require('jquery');

    require('bootstrap-sass');
} catch (e) {}

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

window.axios = require('axios');

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Next we will register the CSRF Token as a common header with Axios so that
 * all outgoing HTTP requests automatically have it attached. This is just
 * a simple convenience so we don't have to attach every token manually.
 */

let token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

// import Echo from 'laravel-echo'

// window.Pusher = require('pusher-js');

// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: 'your-pusher-key'
// });


window.getUrlParams = () => {
    return window.location.search? qs.parse(window.location.search.replace('?', '')) : null;
}

window.setUrlParams = (params) => {
    return window.location.href.replace(window.location.search, '')+ '?'+ qs.stringify(params);
}



window.setObjectValue = (obj, name, value) => {
    var hasNestedProperties  =   name.split('.');
    switch (hasNestedProperties.length)
    {
        case 1:
            obj[hasNestedProperties[0]] = value;
            break;

        case 2:
            if(!obj[hasNestedProperties[0]]){
                obj[hasNestedProperties[0]] = {};
            }
            obj[hasNestedProperties[0]][hasNestedProperties[1]] = value;
            break;

        case 3:
            if(!obj[hasNestedProperties[0]]){
                obj[hasNestedProperties[0]] = {};
            }
            if(!obj[hasNestedProperties[0]][hasNestedProperties[1]]){
                obj[hasNestedProperties[0]][hasNestedProperties[1]] = {};
            }

            obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]] = value;
            break;

        case 4:
            if(!obj[hasNestedProperties[0]]){
                obj[hasNestedProperties[0]] = {};
            }
            if(!obj[hasNestedProperties[0]][hasNestedProperties[1]]){
                obj[hasNestedProperties[0]][hasNestedProperties[1]] = {};
            }
            if(!obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]]){
                obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]] = {};
            }
            if(!obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]][hasNestedProperties[3]]){
                obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]][hasNestedProperties[3]] = {};
            }
            obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]][hasNestedProperties[3]] = value;
            break;
    }
    return obj;
}


window.getObjectValue = (obj, key) => {
    let hasNestedProperties  =   key.split('.');
    switch (hasNestedProperties.length)
    {
        case 1:
            return obj[hasNestedProperties[0]];
            break;

        case 2:
            if(!obj[hasNestedProperties[0]]){
                return "";
            }
            return obj[hasNestedProperties[0]][hasNestedProperties[1]];
            break;

        case 3:
            if(!obj[hasNestedProperties[0]]){
                return "";
            }
            if(!obj[hasNestedProperties[0]][hasNestedProperties[1]]){
                return "";
            }

            return obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]];
            break;

        case 4:
            if(!obj[hasNestedProperties[0]]){
                return "";
            }
            if(!obj[hasNestedProperties[0]][hasNestedProperties[1]]){
                return "";
            }
            if(!obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]]){
                return "";
            }
            if(!obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]][hasNestedProperties[3]]){
                return "";
            }
            return obj[hasNestedProperties[0]][hasNestedProperties[1]][hasNestedProperties[2]][hasNestedProperties[3]];
            break;
    }
    return "";
}


window.recursiveMap = (children, fn) => {
    return React.Children.map(children, child => {
            if (!React.isValidElement(child)) {
                return child;
            }

            if (child.props.children) {
                let children = recursiveMap(child.props.children, fn);
                child = React.cloneElement(child, {
                    children: React.Children.count(child.props.children) === 1 ? children[0] : children
                });
            }

            return React.cloneElement(child, fn(child));
        }
    );
}