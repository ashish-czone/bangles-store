import React, {Component} from 'react'
import ReactDOM from 'react-dom';
import {Form,InputRow, ButtonRow} from '../Form'
import {PanelGroup, Panel} from 'react-bootstrap'
import {InputRow} from "../../../../../../resources/assets/js/components/Core/Form";


export default class ProductForm extends Component{


    onSubmit(response){
        console.log(response);
    }

    render(){
        let model = this.props.model || {};
        return <Form {...this.props} onSubmit={this.onSubmit.bind(this)}>
            <PanelGroup>
                <Panel>
                    <InputRow />
                </Panel>
            </PanelGroup>
            <ButtonRow/>
        </Form>
    }
}
