import React, {Component} from 'react'
import ReactDOM from 'react-dom';
import {Form,InputRow, ButtonRow} from '../Form'


export default class CrudForm extends Component{


    onSubmit(response){
        console.log(response);
    }

    render(){
        let model = this.props.model || {};
        return <Form {...this.props} onSubmit={this.onSubmit.bind(this)}>
            {Object.keys(this.props.schema.properties).map((column, index) => {
                let widget = this.props.schema.uiSchema[column]['ui:widget'];

                if (widget === 'select'){
                    let options = [];
                    if(this.props.schema.properties[column]['enumNames']){
                        this.props.schema.properties[column]['enumNames'].map((title, index) => {
                            options[this.props.schema.properties[column]['enum'][index]] = title;
                        })
                    }else{
                        options = this.props.schema.properties[column]['enum'];
                    }
                    return <InputRow key={index} type="select" options={options} name={column} value={model[column]}/>
                }else{
                    return <InputRow key={index} type={widget} name={column} value={model[column]}/>
                }

            })}
            <ButtonRow/>
        </Form>
    }
}
