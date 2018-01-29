import React, {Component} from 'react'
import ReactDOM from 'react-dom';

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
