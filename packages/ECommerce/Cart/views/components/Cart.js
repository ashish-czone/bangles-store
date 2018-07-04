import React, {Component} from 'react'
import {PanelGroup, Panel} from 'react-bootstrap'


export default class Cart extends Component{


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
