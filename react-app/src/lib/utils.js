
export const copyState = (state, key, value) => {
    let obj = Object.assign({}, state);
    var hasNestedProperties  =   key.split('.');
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



export const setObjectValue = (obj, key, value) => {
    return setParameter(obj, key, value);
}

export const setComponentObjectValue = (component, obj, key, value) => {
    setParameter(obj, key, value);
}

export const getObjectValue = (obj, key) => {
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

