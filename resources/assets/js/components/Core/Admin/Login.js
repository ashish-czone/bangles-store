import React, {Component} from 'react'
import ReactDOM from 'react-dom';
import {Form,InputRow, ButtonRow} from '../Form'


export default class Login extends Component{


    onSubmit(response){
        window.location.href = response.redirect_url;
    }

    render(){
        return <Form action={this.props.action} onSubmit={this.onSubmit.bind(this)}>
            <InputRow type="text" name="email"/>
            <InputRow type="text" name="password"/>
            <ButtonRow/>
        </Form>
    }
}
