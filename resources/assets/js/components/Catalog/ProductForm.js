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
            <input type="hidden" name="_token" value={this.props.token}/>
            <div className="row">
            <div className="col-md-8">
                <Panel>
                    <InputRow type="text" name="product[title]" label="Title"/>
                    <InputRow type="text" name="product[sku]" label="SKU (Stock Keeping Unit)"/>
                    <InputRow type="textarea" name="product[description]"/>
                    <InputRow type="text" name="product[type]" label="Type (optional)"/>
                    <InputRow type="text" name="product[vendor]" label="Vendor (optional)"/>
                </Panel>
                <Panel>
                    <InputRow type="file" name="product[images][]" multiple/>
                </Panel>
                <Panel>
                    <div className="col-md-6">
                    <InputRow addon="Rs." type="text" name="product[price]"/>
                    </div>
                    <div className="col-md-6">
                    <InputRow addon="Rs." type="text" name="product[compare_at_price]"/>
                    </div>
                    <div className="col-md-6">
                    <InputRow type="checkbox" name="product[taxable]" label="Is Taxable?"/>
                    </div>
                </Panel>
                <Panel>
                    <h3>Shipping</h3>
                    <InputRow type="checkbox" name="product[requires_shipping]" label="Requires Shipping?" checked/>
                    <InputRow type="text" name="product[weight]" label="Weight" addon="Kg"/>
                </Panel>
                <Panel>
                    <h3>Add Variants</h3>
                    <AddRemoveRows>
                        {(idx) => {
                            return <div className="row">
                                <div className="col-md-3">
                                    <InputRow type="text" name={"product[variants]["+idx+"][color]"} placeholder="Color" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow type="text" name={"product[variants]["+idx+"][size]"} placeholder="Size" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow addon="Rs." type="text" name={"product[variants]["+idx+"][price]"} placeholder="Price" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow type="text" name={"product[variants]["+idx+"][sku]"} placeholder="SKU" noLabel/>
                                </div>
                            </div>
                        }}
                    </AddRemoveRows>
                </Panel>
            </div>
            <div className="col-md-4">

                <Panel>
                    <InputRow type="checkbox" name="product[categories][]" options={this.props.categories}/>
                </Panel>
            </div>
            </div>
            <ButtonRow/>
        </Form>
    }
}
