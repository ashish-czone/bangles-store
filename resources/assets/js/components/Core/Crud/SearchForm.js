import React, {Component} from 'react'
import ReactDOM from 'react-dom';
import {Form,InputRow, ButtonRow} from '../Form'
import {Panel} from 'react-bootstrap'

export default class SearchForm extends Component{



    render(){
        let params = getUrlParams();
        let model = (params && params.filters)? params : {filters: []};
        return <Panel header="Search">
            <form className="form-inline" method="GET" action={this.props.action}>
            {Object.keys(this.props.schema.properties).map((column, index) => {
                let widget = this.props.schema.uiSchema[column]['ui:widget'];
                let name = "filters["+column+"]";
                if (widget === 'select'){
                    return <InputRow noLabel key={index} type="select" options={this.props.schema.properties[column]['enum']} placeholder={column} name={name} value={model.filters[column]}/>
                }else{
                    return <InputRow noLabel key={index} type={widget} name={name} value={model.filters[column]} placeholder={column}/>
                }

            })}
            <input type="hidden" name="page" value="1"/>
            <ButtonRow/>
            </form>
        </Panel>
    }
}
