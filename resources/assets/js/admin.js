import React, {Component} from 'react'
import ReactDOM from 'react-dom';
/**
 * First we will load all of this project's JavaScript dependencies which
 * includes React and other helpers. It's a great starting point while
 * building robust, powerful web applications using React + Laravel.
 */

require('./bootstrap');

/**
 * Next, we will create a fresh React component instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */


let reactComponents = {
    //Login: require('./components/Core/Admin/Login').default,
    //CrudForm: require('./components/Core/Crud/CrudForm').default,
    //CrudTable: require('./components/Core/Crud/CrudTable').default,
    //SearchForm: require('./components/Core/Crud/SearchForm').default,
    //FlashMessage: require('./components/Core/FlashMessage').default,
    //ProductForm: require('./components/Catalog/ProductForm').default,
};
_.each(document.querySelectorAll('[data-react]'), element => {
    let props ={};
    Array.prototype.slice.call(element.attributes)
        .forEach(item => {
            try{
                props[item.name] = JSON.parse(item.value);
            }catch(ex){
                props[item.name] = item.value;
            }
        });
    ReactDOM.render(React.createElement(reactComponents[element.getAttribute('data-react')],props),element);
});
