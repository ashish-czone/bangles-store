import React, {Component} from 'react'
import ReactDOM from 'react-dom';
import {Form,InputRow, ButtonRow} from '../Core/Form'
import {PanelGroup, Panel} from 'react-bootstrap'
import AddRemoveRows from '../Core/AddRemoveRows'


export default class ProductForm extends Component{


    onSubmit(response){
        console.log(response);
    }

    render(){
        let model = this.props.model || {};
        return <Form {...this.props} onSubmit={this.onSubmit.bind(this)}>
            <div className="row">
            <div className="col-md-8">
                <Panel>
                    <InputRow type="text" name="title"/>
                    <InputRow type="text" name="sku" label="SKU (Stock Keeping Unit)"/>
                    <InputRow type="textarea" name="description"/>
                </Panel>
                <Panel>
                    <InputRow type="file" name="images" multiple/>
                </Panel>
                <Panel>
                    <div className="col-md-6">
                    <InputRow addon="Rs." type="text" name="price"/>
                    </div>
                    <div className="col-md-6">
                    <InputRow addon="Rs." type="text" name="compare_at_price"/>
                    </div>
                    <div className="col-md-6">
                    <InputRow type="checkbox" name="taxable" label="Is Taxable?"/>
                    </div>
                </Panel>
                <Panel>
                    <h3>Add Variants</h3>
                    <AddRemoveRows>
                        {(idx) => {
                            return <div className="row">
                                <div className="col-md-3">
                                    <InputRow type="text" name={"variants["+idx+"][color]"} placeholder="Color" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow type="text" name={"variants["+idx+"][size]"} placeholder="Size" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow addon="Rs." type="text" name={"variants["+idx+"][price]"} placeholder="Price" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow type="text" name={"variants["+idx+"][sku]"} placeholder="SKU" noLabel/>
                                </div>
                            </div>
                        }}
                    </AddRemoveRows>
                </Panel>
            </div>
            <div className="col-md-4">

                <Panel>
                    <InputRow type="checkbox" name="categories"/>
                </Panel>
            </div>
            </div>
            <ButtonRow/>
        </Form>
    }
}
